<?php

namespace App\Services;

use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CatalogService
{
    public const SORT_FEATURED = 'featured';

    public const SORT_PRICE_ASC = 'price_asc';

    public const SORT_PRICE_DESC = 'price_desc';

    public const SORT_NEWEST = 'newest';

    public const SORT_NAME_ASC = 'name_asc';

    public function __construct(
        private readonly SiteSettingsService $settings,
        private readonly ContactLinkService $contactLinks,
        private readonly SeoService $seo
    ) {}

    /**
     * Supported sort options for storefront catalog listings.
     *
     * @return array<string, string>
     */
    public static function sortOptions(): array
    {
        return [
            self::SORT_FEATURED => 'Featured & In Stock',
            self::SORT_PRICE_ASC => 'Price: Low to High',
            self::SORT_PRICE_DESC => 'Price: High to Low',
            self::SORT_NEWEST => 'Newest Arrivals',
            self::SORT_NAME_ASC => 'Name: A to Z',
        ];
    }

    /**
     * Build storefront home payload.
     *
     * @return array<string, mixed>
     */
    public function homePayload(): array
    {
        $categories = $this->activeCategories();

        $featuredProducts = Product::query()
            ->visibleInStorefront()
            ->inStock()
            ->featured()
            ->with('category')
            ->latest('updated_at')
            ->limit((int) config('renewshop.catalog.featured_limit', 8))
            ->get()
            ->map(fn (Product $product): array => $this->serializeProduct($product))
            ->values()
            ->all();

        $latestProducts = Product::query()
            ->visibleInStorefront()
            ->inStock()
            ->with('category')
            ->latest()
            ->limit((int) config('renewshop.catalog.featured_limit', 8))
            ->get()
            ->map(fn (Product $product): array => $this->serializeProduct($product))
            ->values()
            ->all();

        return [
            'categories' => $categories->map(fn (Category $category): array => $this->serializeCategory($category))->all(),
            'featured_products' => $featuredProducts,
            'latest_products' => $latestProducts,
            'contact' => $this->contactLinks->publicContactPayload(),
            'social_links' => $this->settings->publicSocialLinks(),
            'seo' => $this->seo->forHome(),
        ];
    }

    /**
     * Build filtered, sorted, paginated catalog payload.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function catalogPayload(array $filters): array
    {
        $paginator = $this->queryProducts($filters);

        return [
            'products' => $paginator,
            'filters' => $this->normalizeFilters($filters),
            'facets' => $this->filterFacets($filters['category'] ?? null),
            'categories' => $this->activeCategories()->map(fn (Category $category): array => $this->serializeCategory($category))->all(),
            'contact' => $this->contactLinks->publicContactPayload(),
            'social_links' => $this->settings->publicSocialLinks(),
            'seo' => $this->seo->forCatalog($filters, $paginator),
        ];
    }

    /**
     * Build category-scoped catalog payload.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function categoryPayload(Category $category, array $filters): array
    {
        abort_unless($category->is_active, 404);

        $scopedFilters = array_merge($filters, ['category' => $category->slug]);
        $paginator = $this->queryProducts($scopedFilters);

        return [
            'category' => $this->serializeCategory($category, detailed: true),
            'products' => $paginator,
            'filters' => $this->normalizeFilters($scopedFilters),
            'facets' => $this->filterFacets($category->slug),
            'categories' => $this->activeCategories()->map(fn (Category $item): array => $this->serializeCategory($item))->all(),
            'contact' => $this->contactLinks->publicContactPayload(),
            'social_links' => $this->settings->publicSocialLinks(),
            'seo' => $this->seo->forCategory($category, $paginator),
        ];
    }

    /**
     * Build product detail payload.
     *
     * @return array<string, mixed>
     */
    public function productPayload(Product $product): array
    {
        $product->loadMissing('category');

        abort_unless(
            $product->is_active && $product->category !== null && $product->category->is_active,
            404
        );

        $relatedProducts = Product::query()
            ->visibleInStorefront()
            ->inStock()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->with('category')
            ->orderByDesc('is_featured')
            ->latest()
            ->limit((int) config('renewshop.catalog.related_limit', 4))
            ->get()
            ->map(fn (Product $related): array => $this->serializeProduct($related))
            ->values()
            ->all();

        return [
            'product' => $this->serializeProduct($product, detailed: true),
            'related_products' => $relatedProducts,
            'categories' => $this->activeCategories()->map(fn (Category $category): array => $this->serializeCategory($category))->all(),
            'contact' => $this->contactLinks->publicContactPayload(),
            'social_links' => $this->settings->publicSocialLinks(),
            'whatsapp_url' => $this->contactLinks->productWhatsAppUrl($product),
            'call_url' => $this->contactLinks->callUrl(),
            'seo' => $this->seo->forProduct($product),
        ];
    }

    /**
     * Execute filtered & sorted product pagination query.
     *
     * @param  array<string, mixed>  $filters
     */
    private function queryProducts(array $filters): LengthAwarePaginator
    {
        $normalized = $this->normalizeFilters($filters);

        $query = Product::query()
            ->visibleInStorefront()
            ->with('category');

        if ($normalized['q'] !== null) {
            $term = '%'.addcslashes($normalized['q'], '%_\\').'%';
            $query->where(function (Builder $sub) use ($term): void {
                $sub->where('title', 'like', $term)
                    ->orWhere('brand', 'like', $term)
                    ->orWhere('model_name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('condition_notes', 'like', $term);
            });
        }

        if ($normalized['category'] !== null) {
            $categorySlug = $normalized['category'];
            $query->whereHas('category', function (Builder $categoryQuery) use ($categorySlug): void {
                $categoryQuery->where('slug', $categorySlug);
            });
        }

        if ($normalized['brand'] !== null) {
            $query->whereRaw('LOWER(brand) = ?', [strtolower($normalized['brand'])]);
        }

        if ($normalized['grade'] !== null) {
            $query->ofGrade($normalized['grade']);
        }

        if ($normalized['min_price'] !== null) {
            $query->where('price', '>=', $normalized['min_price']);
        }

        if ($normalized['max_price'] !== null) {
            $query->where('price', '<=', $normalized['max_price']);
        }

        if ($normalized['in_stock'] === true) {
            $query->inStock();
        }

        $this->applySorting($query, $normalized['sort']);

        return $query
            ->paginate($normalized['per_page'])
            ->withQueryString()
            ->through(fn (Product $product): array => $this->serializeProduct($product));
    }

    private function applySorting(Builder $query, string $sort): void
    {
        match ($sort) {
            self::SORT_PRICE_ASC => $query->orderBy('price')->orderByDesc('is_featured'),
            self::SORT_PRICE_DESC => $query->orderByDesc('price')->orderByDesc('is_featured'),
            self::SORT_NEWEST => $query->latest('created_at'),
            self::SORT_NAME_ASC => $query->orderBy('title'),
            default => $query
                ->orderByDesc('is_featured')
                ->orderByRaw('CASE WHEN stock_quantity > 0 THEN 0 ELSE 1 END')
                ->latest('updated_at'),
        };
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function normalizeFilters(array $filters): array
    {
        $defaultPerPage = (int) config('renewshop.catalog.per_page', 12);
        $maxPerPage = (int) config('renewshop.catalog.max_per_page', 48);

        $perPage = isset($filters['per_page']) && is_numeric($filters['per_page'])
            ? max(1, min($maxPerPage, (int) $filters['per_page']))
            : $defaultPerPage;

        $sort = isset($filters['sort']) && array_key_exists((string) $filters['sort'], self::sortOptions())
            ? (string) $filters['sort']
            : self::SORT_FEATURED;

        return [
            'q' => filled($filters['q'] ?? null) ? trim((string) $filters['q']) : null,
            'category' => filled($filters['category'] ?? null) ? trim((string) $filters['category']) : null,
            'brand' => filled($filters['brand'] ?? null) ? trim((string) $filters['brand']) : null,
            'grade' => filled($filters['grade'] ?? null) ? trim((string) $filters['grade']) : null,
            'min_price' => isset($filters['min_price']) && $filters['min_price'] !== '' ? (float) $filters['min_price'] : null,
            'max_price' => isset($filters['max_price']) && $filters['max_price'] !== '' ? (float) $filters['max_price'] : null,
            'in_stock' => filter_var($filters['in_stock'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'sort' => $sort,
            'per_page' => $perPage,
        ];
    }

    /**
     * @return Collection<int, Category>
     */
    private function activeCategories(): Collection
    {
        return Category::query()
            ->active()
            ->ordered()
            ->withCount(['products' => fn (Builder $query): Builder => $query->active()])
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function filterFacets(?string $categorySlug = null): array
    {
        $brandQuery = Product::query()
            ->visibleInStorefront()
            ->select('brand')
            ->distinct()
            ->orderBy('brand');

        if ($categorySlug !== null) {
            $brandQuery->whereHas('category', fn (Builder $q): Builder => $q->where('slug', $categorySlug));
        }

        return [
            'brands' => $brandQuery->pluck('brand')->filter()->values()->all(),
            'quality_grades' => QualityGrade::options(),
            'sort_options' => self::sortOptions(),
        ];
    }

    /**
     * Serialize a Category cleanly for public responses (excluding admin-internal fields).
     *
     * @return array<string, mixed>
     */
    private function serializeCategory(Category $category, bool $detailed = false): array
    {
        $data = [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'url' => route('categories.show', $category),
        ];

        if (isset($category->products_count)) {
            $data['products_count'] = (int) $category->products_count;
        }

        if ($detailed) {
            $data['sort_order'] = $category->sort_order;
        }

        return $data;
    }

    /**
     * Serialize a Product cleanly for public storefront responses (never exposes B2B vendor_id).
     *
     * @return array<string, mixed>
     */
    private function serializeProduct(Product $product, bool $detailed = false): array
    {
        $data = [
            'id' => $product->id,
            'title' => $product->title,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'brand' => $product->brand,
            'model_name' => $product->model_name,
            'quality_grade' => $product->quality_grade?->value,
            'quality_grade_label' => $product->qualityGradeLabel(),
            'warranty_months' => $product->warranty_months,
            'price' => (float) $product->price,
            'compare_at_price' => $product->compare_at_price !== null ? (float) $product->compare_at_price : null,
            'discount_percentage' => $product->discountPercentage(),
            'stock_quantity' => $product->stock_quantity,
            'in_stock' => $product->isInStock(),
            'is_featured' => $product->is_featured,
            'primary_image_url' => $product->primaryImageUrl(),
            'image_urls' => $product->imageUrls(),
            'url' => route('products.show', $product),
            'whatsapp_url' => $this->contactLinks->productWhatsAppUrl($product),
            'category' => $product->category !== null ? $this->serializeCategory($product->category) : null,
        ];

        if ($detailed) {
            $data['condition_notes'] = $product->condition_notes;
            $data['specs'] = $product->specs ?? [];
            $data['prepaid_only'] = true;
            $data['shipping_origin'] = $this->settings->baseCity().', '.$this->settings->baseCountry();
        }

        return $data;
    }
}

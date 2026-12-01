<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class SeoService
{
    public function __construct(
        private readonly SiteSettingsService $settings,
        private readonly ContactLinkService $contactLinks
    ) {}

    /**
     * Build SEO metadata + JSON-LD for the Home page.
     *
     * @return array<string, mixed>
     */
    public function forHome(): array
    {
        $defaults = $this->settings->seoDefaults();
        $brand = $this->settings->brandName();

        $title = $defaults['default_title'];
        $description = $defaults['default_description'];
        $canonical = route('home');
        $ogImage = $this->resolveAbsoluteUrl($defaults['default_og_image']);

        return [
            'meta_title' => $title,
            'meta_description' => $description,
            'canonical_url' => $canonical,
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImage,
            'og_type' => 'website',
            'robots' => $defaults['default_robots'],
            'json_ld' => [
                $this->organizationSchema(),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => $brand,
                    'url' => $canonical,
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('catalog.index').'?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    }

    /**
     * Build SEO metadata + JSON-LD for the Catalog listing page.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function forCatalog(array $filters = [], ?LengthAwarePaginator $products = null): array
    {
        $defaults = $this->settings->seoDefaults();
        $brand = $this->settings->brandName();

        $hasSearchOrFacets = filled($filters['q'] ?? null)
            || filled($filters['category'] ?? null)
            || filled($filters['brand'] ?? null)
            || filled($filters['grade'] ?? null)
            || filled($filters['min_price'] ?? null)
            || filled($filters['max_price'] ?? null)
            || ! empty($filters['in_stock']);

        $page = $products?->currentPage() ?? 1;
        $canonical = $page > 1 && ! $hasSearchOrFacets
            ? route('catalog.index', ['page' => $page])
            : route('catalog.index');

        $title = filled($filters['q'] ?? null)
            ? "Search: {$filters['q']} | Renewed Devices | {$brand}"
            : "Renewed Laptops, Tablets & Smartphones | {$brand} India";

        $description = "Browse certified renewed laptops, tablets, and smartphones in India from {$brand} (Delhi). Multi-point quality tested with 100% prepaid pan-India dispatch.";

        return [
            'meta_title' => $title,
            'meta_description' => $description,
            'canonical_url' => $canonical,
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $this->resolveAbsoluteUrl($defaults['default_og_image']),
            'og_type' => 'website',
            'robots' => $hasSearchOrFacets ? 'noindex, follow' : $defaults['default_robots'],
            'json_ld' => [
                $this->organizationSchema(),
                $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Renewed Devices', 'url' => route('catalog.index')],
                ]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => $title,
                    'description' => $description,
                    'url' => $canonical,
                ],
            ],
        ];
    }

    /**
     * Build SEO metadata + JSON-LD for a Category listing page.
     *
     * @return array<string, mixed>
     */
    public function forCategory(Category $category, ?LengthAwarePaginator $products = null): array
    {
        $defaults = $this->settings->seoDefaults();
        $brand = $this->settings->brandName();
        $categoryUrl = route('categories.show', $category);

        $title = $this->firstFilled(
            $category->meta_title,
            "Renewed {$category->name} in India | Quality Tested | {$brand}"
        );

        $description = $this->firstFilled(
            $category->meta_description,
            $this->summarizeText($category->description),
            "Shop certified renewed {$category->name} in India at {$brand} (Delhi). Thoroughly tested, B2B sourced, 100% prepaid delivery across India."
        );

        $page = $products?->currentPage() ?? 1;
        $canonical = $this->firstFilled(
            $category->canonical_url,
            $page > 1 ? route('categories.show', ['category' => $category, 'page' => $page]) : $categoryUrl
        );

        $ogTitle = $this->firstFilled($category->og_title, $title);
        $ogDescription = $this->firstFilled($category->og_description, $description);
        $ogImage = $this->resolveAbsoluteUrl($this->firstFilled($category->og_image, $defaults['default_og_image']));
        $robots = $category->normalizedRobots($defaults['default_robots']);

        return [
            'meta_title' => $title,
            'meta_description' => $description,
            'canonical_url' => $canonical,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_type' => 'website',
            'robots' => $robots,
            'json_ld' => [
                $this->organizationSchema(),
                $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => $category->name, 'url' => $categoryUrl],
                ]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => $title,
                    'description' => $description,
                    'url' => $canonical,
                ],
            ],
        ];
    }

    /**
     * Build SEO metadata + JSON-LD (`Product`, `BreadcrumbList`, `Organization`) for a Product page.
     *
     * @return array<string, mixed>
     */
    public function forProduct(Product $product): array
    {
        $product->loadMissing('category');
        $defaults = $this->settings->seoDefaults();
        $brand = $this->settings->brandName();
        $productUrl = route('products.show', $product);

        $gradeLabel = $product->qualityGradeLabel();
        $gradeSuffix = $gradeLabel ? " ({$gradeLabel})" : '';
        $warrantyText = $product->warranty_months > 0
            ? "{$product->warranty_months}-month warranty"
            : 'quality tested';

        $title = $this->firstFilled(
            $product->meta_title,
            "{$product->title}{$gradeSuffix} | Renewed {$product->brand} | {$brand}"
        );

        $description = $this->firstFilled(
            $product->meta_description,
            $this->summarizeText($product->condition_notes),
            "Buy renewed {$product->title} at Rs. ".number_format((float) $product->price, 0)." in India ({$warrantyText}). 100% prepaid orders dispatched from Delhi by {$brand}."
        );

        $canonical = $this->firstFilled($product->canonical_url, $productUrl);
        $ogTitle = $this->firstFilled($product->og_title, $title);
        $ogDescription = $this->firstFilled($product->og_description, $description);
        $ogImage = $this->resolveAbsoluteUrl(
            $this->firstFilled($product->og_image, $product->primaryImageUrl(), $defaults['default_og_image'])
        );

        $robots = $product->is_active
            ? $product->normalizedRobots($defaults['default_robots'])
            : 'noindex, nofollow';

        $breadcrumbs = [
            ['name' => 'Home', 'url' => route('home')],
        ];
        if ($product->category !== null) {
            $breadcrumbs[] = [
                'name' => $product->category->name,
                'url' => route('categories.show', $product->category),
            ];
        }
        $breadcrumbs[] = ['name' => $product->title, 'url' => $productUrl];

        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->title,
            'sku' => $product->sku,
            'brand' => [
                '@type' => 'Brand',
                'name' => $product->brand,
            ],
            'category' => $product->category?->name,
            'description' => $description,
            'itemCondition' => 'https://schema.org/RefurbishedCondition',
            'offers' => [
                '@type' => 'Offer',
                'url' => $productUrl,
                'priceCurrency' => config('renewshop.brand.currency', 'INR'),
                'price' => number_format((float) $product->price, 2, '.', ''),
                'availability' => $product->isInStock()
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/RefurbishedCondition',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => $brand,
                    'url' => route('home'),
                ],
            ],
        ];

        $images = $product->imageUrls();
        if ($images !== []) {
            $productSchema['image'] = $images;
        } elseif ($ogImage !== null) {
            $productSchema['image'] = [$ogImage];
        }

        return [
            'meta_title' => $title,
            'meta_description' => $description,
            'canonical_url' => $canonical,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_type' => 'product',
            'robots' => $robots,
            'json_ld' => [
                $this->organizationSchema(),
                $this->breadcrumbSchema($breadcrumbs),
                $productSchema,
            ],
        ];
    }

    /**
     * Organization / LocalBusiness JSON-LD schema anchored in Delhi, India.
     *
     * @return array<string, mixed>
     */
    public function organizationSchema(): array
    {
        $brand = $this->settings->brandName();
        $phone = '+91-'.$this->settings->callNumber();
        $socialUrls = array_values(array_map(
            static fn (array $link): string => $link['url'],
            $this->settings->publicSocialLinks()
        ));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'LocalBusiness'],
            'name' => $brand,
            'url' => route('home'),
            'telephone' => $phone,
            'email' => $this->settings->supportEmail(),
            'description' => $this->settings->brandTagline(),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $this->settings->baseCity(),
                'addressRegion' => config('renewshop.brand.state', 'Delhi'),
                'addressCountry' => config('renewshop.brand.country_code', 'IN'),
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'India',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $phone,
                'contactType' => 'customer service',
                'areaServed' => 'IN',
                'availableLanguage' => ['English', 'Hindi'],
                'url' => $this->contactLinks->whatsappUrl(),
            ],
        ];

        if ($socialUrls !== []) {
            $schema['sameAs'] = $socialUrls;
        }

        return $schema;
    }

    /**
     * Build Schema.org BreadcrumbList JSON-LD.
     *
     * @param  list<array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public function breadcrumbSchema(array $items): array
    {
        $listItems = [];

        foreach (array_values($items) as $index => $item) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ];
    }

    /**
     * Build dynamic sitemap entries for indexable storefront URLs.
     *
     * @return list<array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    public function sitemapEntries(): array
    {
        $entries = [
            [
                'loc' => route('home'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('catalog.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
        ];

        Category::query()
            ->active()
            ->indexable()
            ->ordered()
            ->get()
            ->each(function (Category $category) use (&$entries): void {
                $entries[] = [
                    'loc' => $this->firstFilled($category->canonical_url, route('categories.show', $category)),
                    'lastmod' => $category->updated_at?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            });

        Product::query()
            ->visibleInStorefront()
            ->indexable()
            ->latest('updated_at')
            ->get()
            ->each(function (Product $product) use (&$entries): void {
                $entries[] = [
                    'loc' => $this->firstFilled($product->canonical_url, route('products.show', $product)),
                    'lastmod' => $product->updated_at?->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ];
            });

        return $entries;
    }

    /**
     * Generate robots.txt directives referencing the dynamic XML sitemap.
     */
    public function robotsTxt(): string
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /inquiries',
            'Disallow: /orders',
            'Sitemap: '.route('seo.sitemap'),
        ];

        return implode("\n", $lines)."\n";
    }

    private function resolveAbsoluteUrl(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $trimmed = trim($path);

        if (Str::startsWith($trimmed, ['http://', 'https://'])) {
            return $trimmed;
        }

        if (Str::startsWith($trimmed, '/')) {
            return url($trimmed);
        }

        return asset('storage/'.ltrim($trimmed, '/'));
    }

    private function summarizeText(?string $text, int $limit = 155): ?string
    {
        if (! is_string($text) || trim($text) === '') {
            return null;
        }

        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? ''), $limit);
    }

    private function firstFilled(?string ...$candidates): string
    {
        foreach ($candidates as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }

        return '';
    }
}

<?php

namespace App\Models;

use App\Enums\ProductCondition;
use App\Enums\QualityGrade;
use App\Models\Concerns\GeneratesUniqueSlug;
use App\Models\Concerns\HasSeoMetadata;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use GeneratesUniqueSlug;
    use HasSeoMetadata;
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'vendor_id',
        'title',
        'slug',
        'sku',
        'brand',
        'model_name',
        'quality_grade',
        'condition_type',
        'condition_notes',
        'warranty_months',
        'specs',
        'images',
        'price',
        'compare_at_price',
        'stock_quantity',
        'is_featured',
        'is_active',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
    ];

    /**
     * Source column used when generating a slug automatically.
     */
    public function slugSourceColumn(): string
    {
        return 'title';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quality_grade' => QualityGrade::class,
            'condition_type' => ProductCondition::class,
            'warranty_months' => 'integer',
            'specs' => 'array',
            'images' => 'array',
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Category this product belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * B2B partner vendor supplying this device.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Customer leads/inquiries referencing this product.
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * Direct prepaid orders placed for this product.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Multi-attribute configuration variants (RAM, Storage, Screen Size).
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Active configuration variants available on the storefront.
     */
    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true);
    }

    public function defaultVariant(): ?ProductVariant
    {
        $variants = $this->relationLoaded('activeVariants')
            ? $this->activeVariants
            : $this->activeVariants()->get();

        return $variants->firstWhere('is_default', true) ?? $variants->first();
    }

    public function effectivePrice(): float
    {
        return (float) ($this->defaultVariant()?->price ?? $this->price);
    }

    public function effectiveStock(): int
    {
        return (int) ($this->defaultVariant()?->stock_quantity ?? $this->stock_quantity);
    }

    /**
     * Scope to active catalog products.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to featured products.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to products currently in stock.
     */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0);
    }

    /**
     * Scope to active and in-stock products available for storefront purchase.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->active()->inStock();
    }

    /**
     * Scope to active products whose parent category is also active.
     */
    public function scopeVisibleInStorefront(Builder $query): Builder
    {
        return $query->active()->whereHas('category', function (Builder $categoryQuery): void {
            $categoryQuery->active();
        });
    }

    /**
     * Scope to products owned by the given user's vendor account.
     */
    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        if ($user->isVendor()) {
            return $query->where('vendor_id', $user->vendor_id);
        }

        return $query;
    }

    /**
     * Scope to filter products by explicit quality grade.
     */
    public function scopeOfGrade(Builder $query, QualityGrade|string $grade): Builder
    {
        $value = $grade instanceof QualityGrade ? $grade->value : $grade;

        return $query->where('quality_grade', $value);
    }

    /**
     * Resolve absolute image URLs for product gallery & SEO schemas.
     *
     * @return list<string>
     */
    public function imageUrls(): array
    {
        $images = is_array($this->images) ? $this->images : [];

        return array_values(array_filter(array_map(static function (mixed $path): ?string {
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
        }, $images)));
    }

    /**
     * Primary product image URL if available.
     */
    public function primaryImageUrl(): ?string
    {
        return $this->imageUrls()[0] ?? null;
    }

    /**
     * Check whether at least one unit is in stock.
     */
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Calculate discount percentage when compare_at_price exceeds price.
     */
    public function discountPercentage(): ?int
    {
        $price = (float) $this->price;
        $compareAt = (float) $this->compare_at_price;

        if ($compareAt <= 0 || $compareAt <= $price) {
            return null;
        }

        return (int) round((($compareAt - $price) / $compareAt) * 100);
    }

    /**
     * Human-readable quality grade label.
     */
    public function qualityGradeLabel(): ?string
    {
        return $this->quality_grade?->getLabel();
    }

    /**
     * Quality grade options keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function qualityGradeOptions(): array
    {
        return QualityGrade::options();
    }
}

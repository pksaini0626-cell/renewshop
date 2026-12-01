<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'ram',
        'storage',
        'screen_size',
        'sku',
        'price',
        'compare_at_price',
        'stock_quantity',
        'is_default',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Human-readable configuration summary, e.g. "16GB RAM / 512GB Storage / 14\"".
     */
    public function summary(): string
    {
        $parts = array_filter([
            $this->ram ? "{$this->ram} RAM" : null,
            $this->storage ? "{$this->storage} Storage" : null,
            $this->screen_size ?: null,
        ]);

        return implode(' / ', $parts);
    }
}

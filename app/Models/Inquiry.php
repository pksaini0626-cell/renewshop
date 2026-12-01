<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'product_variant_id',
        'variant_summary',
        'vendor_id',
        'customer_name',
        'phone',
        'email',
        'city',
        'state',
        'quantity',
        'message',
        'status',
        'admin_notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (Inquiry $inquiry): void {
            if ($inquiry->vendor_id === null && $inquiry->product_id !== null) {
                $inquiry->vendor_id = Product::query()
                    ->whereKey($inquiry->product_id)
                    ->value('vendor_id');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'status' => InquiryStatus::class,
        ];
    }

    /**
     * Optional product associated with this customer inquiry.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Vendor attributed to this inquiry (captured from product at creation time).
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Scope to inquiries owned by the given user's vendor account.
     */
    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        if ($user->isVendor()) {
            return $query->where('vendor_id', $user->vendor_id);
        }

        return $query;
    }

    /**
     * Scope to active/open leads that still need follow-up or conversion.
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [
            InquiryStatus::New->value,
            InquiryStatus::Contacted->value,
            InquiryStatus::Quoted->value,
        ]);
    }

    /**
     * Scope to filter inquiries by status.
     */
    public function scopeWithStatus(Builder $query, InquiryStatus|string $status): Builder
    {
        $value = $status instanceof InquiryStatus ? $status->value : $status;

        return $query->where('status', $value);
    }

    /**
     * Human-readable inquiry status label.
     */
    public function statusLabel(): ?string
    {
        return $this->status?->getLabel();
    }

    /**
     * Inquiry status options keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return InquiryStatus::options();
    }
}

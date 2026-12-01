<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProcurementStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;

    public const PAYMENT_METHOD_PREPAID_ONLINE = 'prepaid_online';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_number',
        'product_id',
        'product_variant_id',
        'variant_summary',
        'vendor_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address_line1',
        'shipping_address_line2',
        'shipping_city',
        'shipping_state',
        'shipping_pincode',
        'quantity',
        'unit_price',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_reference',
        'paid_at',
        'procurement_status',
        'order_status',
        'courier_name',
        'tracking_number',
        'dispatched_at',
        'delivered_at',
        'admin_notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (blank($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }

            if (blank($order->payment_method)) {
                $order->payment_method = self::PAYMENT_METHOD_PREPAID_ONLINE;
            }

            if (is_null($order->total_amount) && ! is_null($order->unit_price)) {
                $quantity = max(1, (int) ($order->quantity ?? 1));
                $order->total_amount = number_format((float) $order->unit_price * $quantity, 2, '.', '');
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
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'payment_status' => PaymentStatus::class,
            'paid_at' => 'datetime',
            'procurement_status' => ProcurementStatus::class,
            'order_status' => OrderStatus::class,
            'dispatched_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    /**
     * Ordered product.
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
     * B2B partner vendor fulfilling procurement for this order.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Scope to 100% prepaid online orders.
     */
    public function scopePrepaid(Builder $query): Builder
    {
        return $query->where('payment_method', self::PAYMENT_METHOD_PREPAID_ONLINE);
    }

    /**
     * Scope to orders with verified paid status.
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', PaymentStatus::Paid->value);
    }

    /**
     * Scope to paid orders still awaiting procurement completion.
     */
    public function scopeAwaitingProcurement(Builder $query): Builder
    {
        return $query->paid()->whereIn('procurement_status', [
            ProcurementStatus::PendingProcurement->value,
            ProcurementStatus::SourcingFromVendor->value,
            ProcurementStatus::ReceivedAtHub->value,
        ]);
    }

    /**
     * Scope to prepaid, paid orders that are ready to ship from the hub.
     */
    public function scopeReadyForDispatch(Builder $query): Builder
    {
        return $query
            ->prepaid()
            ->paid()
            ->where('procurement_status', ProcurementStatus::ReadyToShip->value)
            ->whereNotIn('order_status', [
                OrderStatus::Shipped->value,
                OrderStatus::Delivered->value,
                OrderStatus::Cancelled->value,
                OrderStatus::Returned->value,
            ]);
    }

    /**
     * Check whether the order uses the platform's prepaid payment method.
     */
    public function isPrepaid(): bool
    {
        return $this->payment_method === self::PAYMENT_METHOD_PREPAID_ONLINE;
    }

    /**
     * Check whether payment status is paid.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    /**
     * Verify that the order is prepaid, marked paid, and has a payment reference.
     */
    public function isPrepaidVerified(): bool
    {
        return $this->isPrepaid()
            && $this->isPaid()
            && filled($this->payment_reference);
    }

    /**
     * Determine whether the order can be dispatched to the customer.
     */
    public function canBeDispatched(): bool
    {
        return $this->isPrepaidVerified()
            && $this->procurement_status === ProcurementStatus::ReadyToShip
            && ! in_array($this->order_status, [OrderStatus::Cancelled, OrderStatus::Returned], true);
    }

    /**
     * Generate a unique order number for RenewShop orders.
     */
    public static function generateOrderNumber(): string
    {
        return 'RNS-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }

    /**
     * Supported payment methods (100% prepaid only; no COD).
     *
     * @return array<string, string>
     */
    public static function paymentMethodOptions(): array
    {
        return [
            self::PAYMENT_METHOD_PREPAID_ONLINE => 'Prepaid Online (UPI / Card / NetBanking)',
        ];
    }

    /**
     * Payment status options keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function paymentStatusOptions(): array
    {
        return PaymentStatus::options();
    }

    /**
     * Procurement status options keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function procurementStatusOptions(): array
    {
        return ProcurementStatus::options();
    }

    /**
     * Order fulfillment status options keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function orderStatusOptions(): array
    {
        return OrderStatus::options();
    }
}

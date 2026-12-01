<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProcurementStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Rules\IndianPhone;
use App\Rules\IndianPincode;
use App\Rules\IndianState;
use App\Services\ContactLinkService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateOrderAction
{
    public function __construct(
        private readonly ContactLinkService $contactLinks
    ) {}

    /**
     * Create a 100% prepaid order request (no payment gateway, no COD) and build WhatsApp link.
     *
     * @param  array<string, mixed>  $data
     * @return array{order: Order, whatsapp_url: string, call_url: string}
     */
    public function execute(array $data): array
    {
        $order = DB::transaction(function () use ($data): Order {
            $product = Product::query()
                ->visibleInStorefront()
                ->lockForUpdate()
                ->find($data['product_id'] ?? null);

            if ($product === null) {
                throw ValidationException::withMessages([
                    'product_id' => 'The selected device is currently unavailable.',
                ]);
            }

            $quantity = max(1, (int) ($data['quantity'] ?? 1));

            if ($product->stock_quantity < $quantity) {
                $message = $product->stock_quantity > 0
                    ? "Only {$product->stock_quantity} unit(s) available for this device."
                    : 'This device is currently out of stock.';

                throw ValidationException::withMessages([
                    'quantity' => $message,
                ]);
            }

            $phone = IndianPhone::normalize($data['customer_phone'] ?? null);
            $state = IndianState::normalize($data['shipping_state'] ?? null);
            $pincode = IndianPincode::normalize($data['shipping_pincode'] ?? null);

            if ($phone === null || $state === null || $pincode === null) {
                throw ValidationException::withMessages([
                    'shipping_pincode' => 'Valid Indian contact and shipping details are required.',
                ]);
            }

            $variant = null;
            if (! empty($data['product_variant_id'])) {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->active()
                    ->find($data['product_variant_id']);
            }

            $effectiveUnitPrice = (float) ($variant?->price ?? $product->price);
            $unitPrice = number_format($effectiveUnitPrice, 2, '.', '');
            $totalAmount = number_format($effectiveUnitPrice * $quantity, 2, '.', '');

            $order = Order::query()->create([
                'order_number' => $this->uniqueOrderNumber(),
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'variant_summary' => $variant?->summary() ?: ($data['variant_summary'] ?? null),
                'vendor_id' => $product->vendor_id,
                'customer_name' => trim((string) $data['customer_name']),
                'customer_email' => strtolower(trim((string) $data['customer_email'])),
                'customer_phone' => $phone,
                'shipping_address_line1' => trim((string) $data['shipping_address_line1']),
                'shipping_address_line2' => filled($data['shipping_address_line2'] ?? null)
                    ? trim((string) $data['shipping_address_line2'])
                    : null,
                'shipping_city' => trim((string) $data['shipping_city']),
                'shipping_state' => $state,
                'shipping_pincode' => $pincode,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'payment_method' => Order::PAYMENT_METHOD_PREPAID_ONLINE,
                'payment_status' => PaymentStatus::Pending,
                'procurement_status' => ProcurementStatus::PendingProcurement,
                'order_status' => OrderStatus::Pending,
            ]);

            $order->setRelation('product', $product);

            return $order;
        });

        return [
            'order' => $order,
            'whatsapp_url' => $this->contactLinks->orderWhatsAppUrl($order),
            'call_url' => $this->contactLinks->callUrl(),
        ];
    }

    private function uniqueOrderNumber(): string
    {
        do {
            $orderNumber = Order::generateOrderNumber();
        } while (Order::withTrashed()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}

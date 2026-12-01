<?php

namespace App\Services;

use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Rules\IndianPhone;

class ContactLinkService
{
    public function __construct(
        private readonly SiteSettingsService $settings
    ) {}

    /**
     * Convert an Indian phone number into E.164 digits without leading '+' (e.g. 917900040080).
     */
    public function toWhatsAppDigits(?string $phone = null): string
    {
        $raw = $phone ?? $this->settings->whatsappNumber();
        $normalized = IndianPhone::normalize($raw);

        if ($normalized !== null) {
            return config('renewshop.contact.phone_country_code', '91').$normalized;
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        return $digits !== '' ? $digits : '917900040080';
    }

    /**
     * Build a clickable tel: URI for direct customer calls.
     */
    public function callUrl(?string $phone = null): string
    {
        $raw = $phone ?? $this->settings->callNumber();
        $normalized = IndianPhone::normalize($raw) ?? '7900040080';

        return 'tel:+'.config('renewshop.contact.phone_country_code', '91').$normalized;
    }

    /**
     * Build a WhatsApp chat URL with an optional pre-filled message.
     */
    public function whatsappUrl(?string $message = null, ?string $phone = null): string
    {
        $base = 'https://wa.me/'.$this->toWhatsAppDigits($phone);

        if (filled($message)) {
            return $base.'?text='.rawurlencode((string) $message);
        }

        return $base;
    }

    /**
     * Build a clickable tel: URI for direct calls to a customer's Indian mobile number.
     */
    public function customerCallUrl(string $customerPhone): string
    {
        return $this->callUrl($customerPhone);
    }

    /**
     * Build a WhatsApp chat URL targeting a customer's Indian mobile number (for admin follow-up).
     */
    public function customerWhatsAppUrl(string $customerPhone, ?string $message = null): string
    {
        return $this->whatsappUrl($message, $customerPhone);
    }

    /**
     * Build a pre-filled WhatsApp inquiry link for a specific product page.
     */
    public function productWhatsAppUrl(Product $product, int $quantity = 1): string
    {
        $productUrl = route('products.show', $product);
        $priceFormatted = 'Rs. '.number_format((float) $product->price, 0);

        $lines = [
            "Hi {$this->settings->brandName()} Team,",
            "I'm interested in this renewed device:",
            "Product: {$product->title} (SKU: {$product->sku})",
            "Price: {$priceFormatted} | Qty: {$quantity}",
            "Link: {$productUrl}",
            'Please share availability & prepaid payment details.',
        ];

        return $this->whatsappUrl(implode("\n", $lines));
    }

    /**
     * Build a pre-filled WhatsApp URL after saving a customer Inquiry.
     */
    public function inquiryWhatsAppUrl(Inquiry $inquiry): string
    {
        $inquiry->loadMissing('product');

        $lines = [
            "Hi {$this->settings->brandName()} Team, I just submitted an inquiry (#{$inquiry->id}).",
            "Name: {$inquiry->customer_name}",
            "Phone: {$inquiry->phone}",
        ];

        $location = trim(implode(', ', array_filter([$inquiry->city, $inquiry->state])));
        if ($location !== '') {
            $lines[] = "Location: {$location}, India";
        }

        if ($inquiry->product !== null) {
            $price = 'Rs. '.number_format((float) $inquiry->product->price, 0);
            $lines[] = "Device: {$inquiry->product->title} (SKU: {$inquiry->product->sku}, {$price})";
        }

        $lines[] = "Quantity: {$inquiry->quantity}";

        if (filled($inquiry->message)) {
            $lines[] = "Note: {$inquiry->message}";
        }

        return $this->whatsappUrl(implode("\n", $lines));
    }

    /**
     * Build a pre-filled WhatsApp URL for a 100% prepaid order request.
     */
    public function orderWhatsAppUrl(Order $order): string
    {
        $order->loadMissing('product');

        $productTitle = $order->product?->title ?? 'Renewed Device';
        $productSku = $order->product?->sku ?? 'N/A';
        $unitPrice = 'Rs. '.number_format((float) $order->unit_price, 2);
        $totalAmount = 'Rs. '.number_format((float) $order->total_amount, 2);

        $addressParts = array_filter([
            $order->shipping_address_line1,
            $order->shipping_address_line2,
            $order->shipping_city,
            $order->shipping_state,
            $order->shipping_pincode,
            'India',
        ]);

        $lines = [
            "Hi {$this->settings->brandName()} Team, I placed a 100% Prepaid Order Request.",
            "Order Number: {$order->order_number}",
            "Product: {$productTitle} (SKU: {$productSku})",
            "Quantity: {$order->quantity} x {$unitPrice}",
            "Total Prepaid Amount: {$totalAmount}",
            'Payment Policy: 100% Prepaid Only (No COD)',
            "Customer: {$order->customer_name} ({$order->customer_phone})",
            'Delivery Address: '.implode(', ', $addressParts),
            'Please share UPI / Bank Transfer details for payment verification and Delhi dispatch.',
        ];

        return $this->whatsappUrl(implode("\n", $lines));
    }

    /**
     * Public contact & policy payload exposed across storefront endpoints.
     *
     * @return array<string, mixed>
     */
    public function publicContactPayload(): array
    {
        return [
            'brand_name' => $this->settings->brandName(),
            'whatsapp_number' => $this->settings->whatsappNumber(),
            'call_number' => $this->settings->callNumber(),
            'support_email' => $this->settings->supportEmail(),
            'base_city' => $this->settings->baseCity(),
            'base_country' => $this->settings->baseCountry(),
            'whatsapp_url' => $this->whatsappUrl("Hi {$this->settings->brandName()} Team, I need help choosing a renewed device."),
            'call_url' => $this->callUrl(),
            'prepaid_only' => true,
            'prepaid_notice' => $this->settings->prepaidNotice(),
        ];
    }
}

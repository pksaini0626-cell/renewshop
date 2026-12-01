<?php

namespace App\Actions;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Rules\IndianPhone;
use App\Rules\IndianState;
use App\Services\ContactLinkService;
use Illuminate\Validation\ValidationException;

class CreateInquiryAction
{
    public function __construct(
        private readonly ContactLinkService $contactLinks
    ) {}

    /**
     * Persist a customer inquiry/lead and generate WhatsApp + Call links.
     *
     * @param  array<string, mixed>  $data
     * @return array{inquiry: Inquiry, whatsapp_url: string, call_url: string}
     */
    public function execute(array $data): array
    {
        $product = null;

        if (! empty($data['product_id'])) {
            $product = Product::query()
                ->visibleInStorefront()
                ->find($data['product_id']);

            if ($product === null) {
                throw ValidationException::withMessages([
                    'product_id' => 'The selected device is not available for inquiry.',
                ]);
            }
        }

        $normalizedPhone = IndianPhone::normalize($data['phone'] ?? null);
        if ($normalizedPhone === null) {
            throw ValidationException::withMessages([
                'phone' => 'Please enter a valid 10-digit Indian mobile number.',
            ]);
        }

        $normalizedState = null;
        if (! empty($data['state'])) {
            $normalizedState = IndianState::normalize($data['state']);
        }

        $variant = null;
        if ($product && ! empty($data['product_variant_id'])) {
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->find($data['product_variant_id']);
        }

        $inquiry = Inquiry::query()->create([
            'product_id' => $product?->id,
            'product_variant_id' => $variant?->id,
            'variant_summary' => $variant?->summary() ?: ($data['variant_summary'] ?? null),
            'customer_name' => trim((string) $data['customer_name']),
            'phone' => $normalizedPhone,
            'email' => filled($data['email'] ?? null) ? strtolower(trim((string) $data['email'])) : null,
            'city' => filled($data['city'] ?? null) ? trim((string) $data['city']) : null,
            'state' => $normalizedState,
            'quantity' => max(1, (int) ($data['quantity'] ?? 1)),
            'message' => filled($data['message'] ?? null) ? trim((string) $data['message']) : null,
            'status' => InquiryStatus::New,
        ]);

        if ($product !== null) {
            $inquiry->setRelation('product', $product);
        }

        return [
            'inquiry' => $inquiry,
            'whatsapp_url' => $this->contactLinks->inquiryWhatsAppUrl($inquiry),
            'call_url' => $this->contactLinks->callUrl(),
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Rules\IndianPhone;
use App\Rules\IndianState;
use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'variant_summary' => ['nullable', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', new IndianPhone],
            'email' => ['nullable', 'email', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', new IndianState],
            'country' => ['nullable', 'string', 'in:India,IN,india,in'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:500'],
            'message' => ['nullable', 'string', 'max:2000'],
            'redirect_to_whatsapp' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'country.in' => 'RenewShop serves India-only customers.',
        ];
    }
}

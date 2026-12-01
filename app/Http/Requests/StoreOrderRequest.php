<?php

namespace App\Http\Requests;

use App\Models\Order;
use App\Rules\IndianPhone;
use App\Rules\IndianPincode;
use App\Rules\IndianState;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'variant_summary' => ['nullable', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', new IndianPhone],
            'shipping_address_line1' => ['required', 'string', 'min:5', 'max:255'],
            'shipping_address_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'min:2', 'max:100'],
            'shipping_state' => ['required', new IndianState],
            'shipping_pincode' => ['required', new IndianPincode],
            'country' => ['nullable', 'string', 'in:India,IN,india,in'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'payment_method' => ['nullable', 'string', 'in:'.Order::PAYMENT_METHOD_PREPAID_ONLINE],
            'redirect_to_whatsapp' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payment_method.in' => 'RenewShop accepts 100% prepaid orders only. Cash on Delivery (COD) is not available.',
            'country.in' => 'RenewShop delivers exclusively within India.',
        ];
    }
}

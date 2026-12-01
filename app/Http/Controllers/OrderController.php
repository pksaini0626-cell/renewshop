<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderAction;
use App\Http\Requests\StoreOrderRequest;
use App\Services\SiteSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function store(
        StoreOrderRequest $request,
        CreateOrderAction $action,
        SiteSettingsService $settings
    ): JsonResponse|RedirectResponse {
        $result = $action->execute($request->validated());
        $order = $result['order'];

        $payload = [
            'message' => 'Prepaid order request created. Share your order summary on WhatsApp to complete prepaid verification.',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'product_id' => $order->product_id,
                'quantity' => $order->quantity,
                'unit_price' => (float) $order->unit_price,
                'total_amount' => (float) $order->total_amount,
                'payment_method' => $order->payment_method,
                'payment_status' => $order->payment_status->value,
                'procurement_status' => $order->procurement_status->value,
                'order_status' => $order->order_status->value,
                'shipping_city' => $order->shipping_city,
                'shipping_state' => $order->shipping_state,
                'shipping_pincode' => $order->shipping_pincode,
            ],
            'whatsapp_url' => $result['whatsapp_url'],
            'call_url' => $result['call_url'],
            'prepaid_notice' => $settings->prepaidNotice(),
        ];

        return $this->submissionResponse(
            $request,
            $payload,
            $result['whatsapp_url'],
            [
                'order_submitted' => true,
                'order_number' => $order->order_number,
                'total_amount' => (float) $order->total_amount,
                'whatsapp_url' => $result['whatsapp_url'],
                'call_url' => $result['call_url'],
            ]
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Actions\CreateInquiryAction;
use App\Http\Requests\StoreInquiryRequest;
use App\Services\SiteSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    public function store(
        StoreInquiryRequest $request,
        CreateInquiryAction $action,
        SiteSettingsService $settings
    ): JsonResponse|RedirectResponse {
        $result = $action->execute($request->validated());
        $inquiry = $result['inquiry'];

        $payload = [
            'message' => 'Inquiry received. Continue on WhatsApp or call us for instant assistance.',
            'inquiry' => [
                'id' => $inquiry->id,
                'product_id' => $inquiry->product_id,
                'customer_name' => $inquiry->customer_name,
                'phone' => $inquiry->phone,
                'city' => $inquiry->city,
                'state' => $inquiry->state,
                'quantity' => $inquiry->quantity,
                'status' => $inquiry->status->value,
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
                'inquiry_submitted' => true,
                'inquiry_id' => $inquiry->id,
                'whatsapp_url' => $result['whatsapp_url'],
                'call_url' => $result['call_url'],
            ]
        );
    }
}

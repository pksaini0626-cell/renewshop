<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class Controller
{
    /**
     * Render a storefront Blade view if available and non-JSON, otherwise return JSON.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function storefrontResponse(Request $request, string $view, array $payload): JsonResponse|View
    {
        if (! $request->expectsJson() && view()->exists($view)) {
            return view($view, $payload);
        }

        return response()->json($payload);
    }

    /**
     * Handle form submission responses cleanly for both JSON clients and web POST forms.
     *
     * @param  array<string, mixed>  $jsonPayload
     * @param  array<string, mixed>  $flashPayload
     */
    protected function submissionResponse(
        Request $request,
        array $jsonPayload,
        string $whatsappUrl,
        array $flashPayload
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson()) {
            return response()->json($jsonPayload, 201);
        }

        if ($request->boolean('redirect_to_whatsapp')) {
            return redirect()->away($whatsappUrl);
        }

        return back()->with($flashPayload);
    }
}

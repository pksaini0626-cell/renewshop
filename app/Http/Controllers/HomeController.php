<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request, CatalogService $catalog): JsonResponse|View
    {
        $payload = $catalog->homePayload();
        $payload['macbooks'] = Product::query()
            ->visibleInStorefront()
            ->where(function ($query): void {
                $query->where('brand', 'like', '%Apple%')
                    ->orWhere('title', 'like', '%MacBook%');
            })
            ->with(['category', 'activeVariants'])
            ->latest('id')
            ->take(4)
            ->get();

        return $this->storefrontResponse($request, 'storefront.home', $payload);
    }
}

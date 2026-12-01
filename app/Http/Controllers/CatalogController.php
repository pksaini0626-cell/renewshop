<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(CatalogFilterRequest $request, CatalogService $catalog): JsonResponse|View
    {
        return $this->storefrontResponse(
            $request,
            'storefront.catalog',
            $catalog->catalogPayload($request->validated())
        );
    }

    public function category(CatalogFilterRequest $request, Category $category, CatalogService $catalog): JsonResponse|View
    {
        return $this->storefrontResponse(
            $request,
            'storefront.category',
            $catalog->categoryPayload($category, $request->validated())
        );
    }

    public function show(Request $request, Product $product, CatalogService $catalog): JsonResponse|View
    {
        return $this->storefrontResponse(
            $request,
            'storefront.product',
            $catalog->productPayload($product)
        );
    }
}

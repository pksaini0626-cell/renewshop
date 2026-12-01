<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\Seo\RobotsController;
use App\Http\Controllers\Seo\SitemapController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

// Storefront & Catalog (SEO-friendly slug routes)
Route::get('/', HomeController::class)->name('home');
Route::get('/products', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/categories/{category:slug}', [CatalogController::class, 'category'])->name('categories.show');
Route::get('/products/{product:slug}', [CatalogController::class, 'show'])->name('products.show');

// Lead / Inquiry & 100% Prepaid Order Request submissions
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribers.store');

// Policy & Info pages
Route::get('/policies/warranty', [PolicyController::class, 'warranty'])->name('policies.warranty');
Route::get('/policies/terms', [PolicyController::class, 'terms'])->name('policies.terms');
Route::get('/policies/privacy', [PolicyController::class, 'privacy'])->name('policies.privacy');

// Technical SEO endpoints
Route::get('/sitemap.xml', SitemapController::class)->name('seo.sitemap');
Route::get('/robots.txt', RobotsController::class)->name('seo.robots');

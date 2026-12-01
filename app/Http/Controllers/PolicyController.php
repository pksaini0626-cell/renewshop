<?php

namespace App\Http\Controllers;

use App\Services\ContactLinkService;
use App\Services\SiteSettingsService;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function __construct(
        private readonly SiteSettingsService $settings,
        private readonly ContactLinkService $contactLinks
    ) {}

    public function prepaid(): View
    {
        return $this->renderPolicy(
            'prepaid',
            '100% Prepaid & Pan-India Self-Shipping Policy',
            'Understand RenewShop.in 100% prepaid policy (no COD) and Delhi-based pan-India self-shipping.'
        );
    }

    public function warranty(): View
    {
        return $this->renderPolicy(
            'warranty',
            'Warranty & Replacement Policy',
            'Seller warranty, hardware testing, and replacement policy for renewed laptops, tablets, and smartphones.'
        );
    }

    public function terms(): View
    {
        return $this->renderPolicy(
            'terms',
            'Terms & Conditions',
            'Terms and conditions for ordering renewed electronics from RenewShop.in in India.'
        );
    }

    public function privacy(): View
    {
        return $this->renderPolicy(
            'privacy',
            'Privacy Policy',
            'How RenewShop.in handles customer contact and shipping details for India-only orders.'
        );
    }

    private function renderPolicy(string $slug, string $title, string $description): View
    {
        return view('storefront.policy', [
            'policySlug' => $slug,
            'policyTitle' => $title,
            'contact' => $this->contactLinks->publicContactPayload(),
            'social_links' => $this->settings->publicSocialLinks(),
            'seo' => [
                'meta_title' => $title.' | renewshop.in',
                'meta_description' => $description,
                'canonical_url' => url()->current(),
                'robots' => 'index, follow',
                'og_type' => 'article',
                'json_ld' => [],
            ],
        ]);
    }
}

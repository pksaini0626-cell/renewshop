<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Seed default site settings and inactive social link placeholders.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'brand_name',
                'value' => config('renewshop.brand.name', 'RenewShop'),
                'group' => SiteSetting::GROUP_GENERAL,
                'type' => 'text',
                'label' => 'Brand Name',
                'description' => 'Storefront brand name displayed across pages and SEO metadata.',
            ],
            [
                'key' => 'brand_tagline',
                'value' => config('renewshop.brand.tagline'),
                'group' => SiteSetting::GROUP_GENERAL,
                'type' => 'text',
                'label' => 'Brand Tagline',
                'description' => 'Short positioning statement for RenewShop.',
            ],
            [
                'key' => 'base_city',
                'value' => config('renewshop.brand.city', 'Delhi'),
                'group' => SiteSetting::GROUP_CONTACT,
                'type' => 'text',
                'label' => 'Base City',
                'description' => 'Primary dispatch and operations hub city.',
            ],
            [
                'key' => 'base_country',
                'value' => config('renewshop.brand.country', 'India'),
                'group' => SiteSetting::GROUP_CONTACT,
                'type' => 'text',
                'label' => 'Country / Service Region',
                'description' => 'Service country (India-only operations).',
            ],
            [
                'key' => 'whatsapp_number',
                'value' => config('renewshop.contact.whatsapp_number', '7900040080'),
                'group' => SiteSetting::GROUP_CONTACT,
                'type' => 'tel',
                'label' => 'WhatsApp Number',
                'description' => '10-digit Indian WhatsApp number for leads and order confirmations.',
            ],
            [
                'key' => 'call_number',
                'value' => config('renewshop.contact.call_number', '7900040080'),
                'group' => SiteSetting::GROUP_CONTACT,
                'type' => 'tel',
                'label' => 'Phone Call Number',
                'description' => '10-digit Indian phone number for direct customer calls.',
            ],
            [
                'key' => 'support_email',
                'value' => config('renewshop.contact.email', 'support@renewshop.in'),
                'group' => SiteSetting::GROUP_CONTACT,
                'type' => 'email',
                'label' => 'Support Email',
                'description' => 'Customer support email address.',
            ],
            [
                'key' => 'prepaid_notice',
                'value' => config('renewshop.policy.prepaid_notice'),
                'group' => SiteSetting::GROUP_POLICY,
                'type' => 'textarea',
                'label' => '100% Prepaid Policy Notice',
                'description' => 'Displayed on product and prepaid order pages (No COD policy).',
            ],
            [
                'key' => 'seo_default_title',
                'value' => config('renewshop.seo.default_title'),
                'group' => SiteSetting::GROUP_SEO,
                'type' => 'text',
                'label' => 'Default Meta Title',
                'description' => 'Fallback meta title for storefront pages.',
            ],
            [
                'key' => 'seo_default_description',
                'value' => config('renewshop.seo.default_description'),
                'group' => SiteSetting::GROUP_SEO,
                'type' => 'textarea',
                'label' => 'Default Meta Description',
                'description' => 'Fallback meta description for storefront pages.',
            ],
            [
                'key' => 'seo_default_og_image',
                'value' => config('renewshop.seo.default_og_image'),
                'group' => SiteSetting::GROUP_SEO,
                'type' => 'text',
                'label' => 'Default OG Image',
                'description' => 'Fallback OpenGraph image path or absolute URL.',
            ],
            [
                'key' => 'seo_default_robots',
                'value' => config('renewshop.seo.default_robots', 'index, follow'),
                'group' => SiteSetting::GROUP_SEO,
                'type' => 'text',
                'label' => 'Default Robots Directive',
                'description' => 'Default robots meta directive when not overridden per page.',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        // Social accounts are not active yet; create placeholders disabled by default.
        $socialPlaceholders = [
            ['platform' => 'instagram', 'label' => 'Instagram', 'sort_order' => 1],
            ['platform' => 'facebook', 'label' => 'Facebook', 'sort_order' => 2],
            ['platform' => 'youtube', 'label' => 'YouTube', 'sort_order' => 3],
            ['platform' => 'linkedin', 'label' => 'LinkedIn', 'sort_order' => 4],
            ['platform' => 'x', 'label' => 'X (Twitter)', 'sort_order' => 5],
        ];

        foreach ($socialPlaceholders as $social) {
            SocialLink::query()->firstOrCreate(
                ['platform' => $social['platform']],
                [
                    'label' => $social['label'],
                    'url' => null,
                    'sort_order' => $social['sort_order'],
                    'is_active' => false,
                ]
            );
        }
    }
}

<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Rules\IndianPhone;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    public const CACHE_SETTINGS_KEY = 'renewshop.site_settings.all';

    public const CACHE_SOCIAL_KEY = 'renewshop.social_links.active';

    /**
     * Flush cached site settings and active social links.
     */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_SETTINGS_KEY);
        Cache::forget(self::CACHE_SOCIAL_KEY);
    }

    /**
     * Return all persisted site settings keyed by setting key.
     *
     * @return array<string, ?string>
     */
    public function all(): array
    {
        $cached = Cache::get(self::CACHE_SETTINGS_KEY);

        if (is_array($cached)) {
            return $cached;
        }

        try {
            $settings = SiteSetting::query()
                ->pluck('value', 'key')
                ->all();

            Cache::put(self::CACHE_SETTINGS_KEY, $settings, now()->addMinutes(30));

            return $settings;
        } catch (QueryException) {
            return [];
        }
    }

    /**
     * Get a single setting value with fallback.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        $settings = $this->all();

        if (array_key_exists($key, $settings) && filled($settings[$key])) {
            return (string) $settings[$key];
        }

        return $default;
    }

    public function brandName(): string
    {
        return (string) $this->get('brand_name', config('renewshop.brand.name', 'RenewShop'));
    }

    public function brandTagline(): string
    {
        return (string) $this->get('brand_tagline', config('renewshop.brand.tagline'));
    }

    public function baseCity(): string
    {
        return (string) $this->get('base_city', config('renewshop.brand.city', 'Delhi'));
    }

    public function baseCountry(): string
    {
        return (string) $this->get('base_country', config('renewshop.brand.country', 'India'));
    }

    public function whatsappNumber(): string
    {
        $raw = $this->get('whatsapp_number', config('renewshop.contact.whatsapp_number', '7900040080'));

        return IndianPhone::normalize($raw) ?? '7900040080';
    }

    public function callNumber(): string
    {
        $raw = $this->get('call_number', config('renewshop.contact.call_number', '7900040080'));

        return IndianPhone::normalize($raw) ?? '7900040080';
    }

    public function supportEmail(): string
    {
        return (string) $this->get('support_email', config('renewshop.contact.email', 'support@renewshop.in'));
    }

    public function prepaidNotice(): string
    {
        return (string) $this->get('prepaid_notice', config('renewshop.policy.prepaid_notice'));
    }

    /**
     * Default SEO settings managed in DB with config fallbacks.
     *
     * @return array{default_title: string, default_description: string, default_og_image: string, default_robots: string}
     */
    public function seoDefaults(): array
    {
        return [
            'default_title' => (string) $this->get('seo_default_title', config('renewshop.seo.default_title')),
            'default_description' => (string) $this->get('seo_default_description', config('renewshop.seo.default_description')),
            'default_og_image' => (string) $this->get('seo_default_og_image', config('renewshop.seo.default_og_image')),
            'default_robots' => (string) $this->get('seo_default_robots', config('renewshop.seo.default_robots', 'index, follow')),
        ];
    }

    /**
     * Active, configured social links ordered for display.
     *
     * @return Collection<int, SocialLink>
     */
    public function activeSocialLinks(): Collection
    {
        $cached = Cache::get(self::CACHE_SOCIAL_KEY);

        if ($cached instanceof Collection) {
            return $cached;
        }

        try {
            $links = SocialLink::query()
                ->active()
                ->ordered()
                ->get();

            Cache::put(self::CACHE_SOCIAL_KEY, $links, now()->addMinutes(30));

            return $links;
        } catch (QueryException) {
            return collect();
        }
    }

    /**
     * Active social links formatted for public API/view responses.
     *
     * @return list<array{platform: string, label: string, url: string}>
     */
    public function publicSocialLinks(): array
    {
        return $this->activeSocialLinks()
            ->map(static fn (SocialLink $link): array => $link->toPublicArray())
            ->values()
            ->all();
    }
}

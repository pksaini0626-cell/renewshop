<?php

namespace App\Models;

use App\Services\SiteSettingsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'platform',
        'label',
        'url',
        'sort_order',
        'is_active',
    ];

    protected static function booted(): void
    {
        $flush = static function (): void {
            SiteSettingsService::flushCache();
        };

        static::saved($flush);
        static::deleted($flush);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope to active links that have a non-empty URL configured.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereNotNull('url')
            ->where('url', '!=', '');
    }

    /**
     * Scope to sort links by configured display order and platform name.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('platform');
    }

    /**
     * Supported social platform options for admin management.
     *
     * @return array<string, string>
     */
    public static function platformOptions(): array
    {
        return [
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'youtube' => 'YouTube',
            'linkedin' => 'LinkedIn',
            'x' => 'X (Twitter)',
            'threads' => 'Threads',
        ];
    }

    /**
     * Format the social link for public storefront / SEO exposure.
     *
     * @return array{platform: string, label: string, url: string}
     */
    public function toPublicArray(): array
    {
        $options = self::platformOptions();

        return [
            'platform' => $this->platform,
            'label' => $this->label ?: ($options[$this->platform] ?? ucfirst($this->platform)),
            'url' => (string) $this->url,
        ];
    }
}

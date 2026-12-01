<?php

namespace App\Models;

use App\Services\SiteSettingsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    public const GROUP_CONTACT = 'contact';

    public const GROUP_GENERAL = 'general';

    public const GROUP_POLICY = 'policy';

    public const GROUP_SEO = 'seo';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'description',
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
     * Scope settings by logical group.
     */
    public function scopeInGroup(Builder $query, string $group): Builder
    {
        return $query->where('group', $group);
    }

    /**
     * Fetch a single setting value directly with optional fallback.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        return app(SiteSettingsService::class)->get($key, $default);
    }

    /**
     * Persist a setting value by key.
     */
    public static function setValue(string $key, ?string $value, array $attributes = []): self
    {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            array_merge($attributes, ['value' => $value])
        );

        return $setting;
    }

    /**
     * Group options for admin organization.
     *
     * @return array<string, string>
     */
    public static function groupOptions(): array
    {
        return [
            self::GROUP_GENERAL => 'General & Brand',
            self::GROUP_CONTACT => 'Contact & WhatsApp',
            self::GROUP_POLICY => 'Prepaid & Shipping Policy',
            self::GROUP_SEO => 'SEO Defaults',
        ];
    }
}

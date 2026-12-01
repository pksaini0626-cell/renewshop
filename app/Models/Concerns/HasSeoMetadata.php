<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasSeoMetadata
{
    /**
     * Standard customizable SEO columns shared by indexable storefront models.
     *
     * @return list<string>
     */
    public static function seoFieldNames(): array
    {
        return [
            'meta_title',
            'meta_description',
            'canonical_url',
            'og_title',
            'og_description',
            'og_image',
            'robots',
        ];
    }

    /**
     * Allowed robots meta directive presets (ideal for Filament Select options).
     *
     * @return array<string, string>
     */
    public static function robotsOptions(): array
    {
        return [
            'index, follow' => 'Index, Follow (Default)',
            'noindex, follow' => 'Noindex, Follow',
            'index, nofollow' => 'Index, Nofollow',
            'noindex, nofollow' => 'Noindex, Nofollow',
        ];
    }

    /**
     * Scope to records allowed for search engine indexing (no explicit "noindex").
     */
    public function scopeIndexable(Builder $query): Builder
    {
        return $query->where(function (Builder $sub): void {
            $sub->whereNull('robots')
                ->orWhereRaw('LOWER(robots) NOT LIKE ?', ['%noindex%']);
        });
    }

    /**
     * Determine whether this record is indexable by search engines.
     */
    public function isIndexable(): bool
    {
        $robots = strtolower((string) ($this->robots ?? ''));

        return ! str_contains($robots, 'noindex');
    }

    /**
     * Return normalized robots directive or fallback.
     */
    public function normalizedRobots(string $fallback = 'index, follow'): string
    {
        $robots = trim((string) ($this->robots ?? ''));

        return $robots !== '' ? $robots : $fallback;
    }
}

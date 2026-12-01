<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

trait GeneratesUniqueSlug
{
    public static function bootGeneratesUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            $sourceColumn = method_exists($model, 'slugSourceColumn')
                ? $model->slugSourceColumn()
                : 'name';

            $rawSlug = filled($model->slug)
                ? (string) $model->slug
                : (string) $model->getAttribute($sourceColumn);

            $baseSlug = Str::slug($rawSlug);

            if ($baseSlug === '') {
                return;
            }

            $model->slug = static::makeUniqueSlug($baseSlug, $model->getKey());
        });
    }

    /**
     * Generate a collision-free slug for the model table.
     */
    protected static function makeUniqueSlug(string $baseSlug, mixed $ignoreId = null): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while (static::slugExists($slug, $ignoreId)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Check whether the given slug already exists on another record.
     */
    protected static function slugExists(string $slug, mixed $ignoreId = null): bool
    {
        $query = static::query();

        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            $query->withTrashed();
        }

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->where('slug', $slug)->exists();
    }
}

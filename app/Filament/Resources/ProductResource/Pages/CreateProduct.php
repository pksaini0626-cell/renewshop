<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /**
     * Filter out empty specification rows before persisting.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['specs'] = self::cleanSpecs($data['specs'] ?? []);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $specs
     * @return array<string, string>
     */
    public static function cleanSpecs(array $specs): array
    {
        return collect($specs)
            ->filter(fn (mixed $value, mixed $key): bool => filled($key) && filled($value))
            ->map(fn (mixed $value): string => trim((string) $value))
            ->all();
    }
}

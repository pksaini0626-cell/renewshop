<?php

namespace App\Filament\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class ProductVariantsSection
{
    public static function make(): Section
    {
        return Section::make('Configuration Variants (RAM / Storage / Screen Size)')
            ->description('Optional per-configuration pricing & stock. When active variants exist, customers can select them on the storefront.')
            ->schema([
                Repeater::make('variants')
                    ->relationship('variants')
                    ->orderColumn('sort_order')
                    ->defaultItems(0)
                    ->columns(4)
                    ->schema([
                        TextInput::make('ram')
                            ->label('RAM')
                            ->placeholder('e.g. 8GB, 16GB, 32GB')
                            ->maxLength(50),
                        TextInput::make('storage')
                            ->label('Storage')
                            ->placeholder('e.g. 256GB, 512GB, 1TB')
                            ->maxLength(50),
                        TextInput::make('screen_size')
                            ->label('Screen Size')
                            ->placeholder('e.g. 13.3", 14", 15.6"')
                            ->maxLength(50),
                        TextInput::make('sku')
                            ->label('Variant SKU')
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                        TextInput::make('price')
                            ->numeric()
                            ->prefix('₹')
                            ->required(),
                        TextInput::make('compare_at_price')
                            ->numeric()
                            ->prefix('₹'),
                        TextInput::make('stock_quantity')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                        Toggle::make('is_default')
                            ->label('Default')
                            ->default(false),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->itemLabel(fn (array $state): string => implode(' / ', array_filter([
                        ! empty($state['ram']) ? $state['ram'] . ' RAM' : null,
                        ! empty($state['storage']) ? $state['storage'] . ' Storage' : null,
                        $state['screen_size'] ?? null,
                    ])) ?: 'New Variant')
                    ->collapsible(),
            ]);
    }
}

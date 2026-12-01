<?php

namespace App\Filament\Resources;

use App\Enums\ProductCondition;
use App\Enums\QualityGrade;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Schemas\ProductVariantsSection;
use App\Filament\Schemas\SeoFields;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDevicePhoneMobile;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('ProductDetails')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Basic & B2B Sourcing')
                        ->columns(2)
                        ->schema([
                            Select::make('category_id')
                                ->relationship('category', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            Select::make('vendor_id')
                                ->label('B2B Partner Vendor')
                                ->relationship('vendor', 'name', fn (Builder $query): Builder => $query->active())
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->helperText('Internal B2B sourcing partner (never exposed publicly).'),

                            TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                                    if ($operation === 'create' || blank($get('slug'))) {
                                        $set('slug', Str::slug((string) $state));
                                    }
                                }),

                            TextInput::make('slug')
                                ->required()
                                ->maxLength(255)
                                ->alphaDash()
                                ->unique(ignoreRecord: true)
                                ->helperText('SEO URL segment: /products/{slug}'),

                            TextInput::make('sku')
                                ->label('SKU')
                                ->required()
                                ->maxLength(100)
                                ->unique(ignoreRecord: true),

                            TextInput::make('brand')
                                ->required()
                                ->maxLength(100)
                                ->placeholder('Lenovo, Dell, HP, Apple, Samsung'),

                            TextInput::make('model_name')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('stock_quantity')
                                ->numeric()
                                ->integer()
                                ->minValue(0)
                                ->default(1)
                                ->required(),

                            Toggle::make('is_featured')
                                ->label('Featured on Home')
                                ->default(false)
                                ->inline(false),

                            Toggle::make('is_active')
                                ->label('Active on Storefront')
                                ->default(true)
                                ->inline(false),
                        ]),

                    Tab::make('Pricing & Quality Grading')
                        ->columns(2)
                        ->schema([
                            Select::make('quality_grade')
                                ->options(QualityGrade::class)
                                ->default(QualityGrade::GradeA)
                                ->required()
                                ->native(false),

                            TextInput::make('warranty_months')
                                ->numeric()
                                ->integer()
                                ->minValue(0)
                                ->default(6)
                                ->suffix('months')
                                ->required(),

                            TextInput::make('price')
                                ->label('Selling Price (100% Prepaid)')
                                ->numeric()
                                ->minValue(0)
                                ->prefix('₹')
                                ->required(),

                            TextInput::make('compare_at_price')
                                ->label('Compare At / Original MRP')
                                ->numeric()
                                ->minValue(0)
                                ->prefix('₹')
                                ->nullable()
                                ->gt('price')
                                ->helperText('Optional higher original price to display savings percentage.'),

                            Textarea::make('condition_notes')
                                ->rows(4)
                                ->placeholder('Multi-point Delhi hub inspection notes, cosmetic condition, battery health, included charger/box...')
                                ->columnSpanFull(),
                        ]),

                    Tab::make('Technical Specs & Media')
                        ->schema([
                            KeyValue::make('specs')
                                ->label('Technical Specifications')
                                ->keyLabel('Specification')
                                ->valueLabel('Details')
                                ->addActionLabel('Add specification')
                                ->default([
                                    'Processor' => '',
                                    'RAM' => '',
                                    'Storage' => '',
                                    'Display' => '',
                                    'Battery' => '',
                                    'Network / Ports' => '',
                                ])
                                ->helperText('Leave unused rows blank or add custom specs for laptops, tablets, or smartphones.'),

                            FileUpload::make('images')
                                ->label('Product Gallery Images')
                                ->image()
                                ->multiple()
                                ->reorderable()
                                ->appendFiles()
                                ->disk('public')
                                ->directory('products')
                                ->maxFiles(8)
                                ->helperText('First image is used as the primary storefront thumbnail and fallback OG image.'),
                        ]),

                    Tab::make('SEO Settings')
                        ->columns(2)
                        ->schema(SeoFields::make()),
                ]),

            ProductVariantsSection::make(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('images')
                    ->label('Photo')
                    ->disk('public')
                    ->circular()
                    ->stacked()
                    ->limit(2),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn (Product $record): string => "{$record->sku} · {$record->brand}"),

                TextColumn::make('category.name')
                    ->badge()
                    ->sortable(),

                TextColumn::make('vendor.name')
                    ->label('B2B Vendor')
                    ->placeholder('Unassigned')
                    ->toggleable(),

                TextColumn::make('quality_grade')
                    ->badge()
                    ->sortable(),

                TextColumn::make('condition_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),

                TextColumn::make('price')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->badge()
                    ->color(fn (int $state): string => $state <= 0 ? 'danger' : ($state <= 2 ? 'warning' : 'success'))
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('robots')
                    ->badge()
                    ->color(fn (?string $state): string => str_contains(strtolower((string) $state), 'noindex') ? 'warning' : 'success')
                    ->placeholder('index, follow')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('vendor_id')
                    ->label('B2B Vendor')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('quality_grade')
                    ->options(QualityGrade::class),

                SelectFilter::make('condition_type')
                    ->label('Product Type')
                    ->options(ProductCondition::class),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),

                TernaryFilter::make('is_featured')
                    ->label('Featured Status'),

                SelectFilter::make('stock_status')
                    ->label('Stock Level')
                    ->options([
                        'in_stock' => 'In Stock (> 0)',
                        'low_stock' => 'Low Stock (1-2 units)',
                        'out_of_stock' => 'Out of Stock (0)',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'in_stock' => $query->where('stock_quantity', '>', 0),
                            'low_stock' => $query->whereBetween('stock_quantity', [1, 2]),
                            'out_of_stock' => $query->where('stock_quantity', '<=', 0),
                            default => $query,
                        };
                    }),

                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('storefront')
                    ->label('URL')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Product $record): string => route('products.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn (Product $record): bool => $record->is_active && ! $record->trashed()),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}

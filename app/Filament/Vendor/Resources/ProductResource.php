<?php

namespace App\Filament\Vendor\Resources;

use App\Enums\ProductCondition;
use App\Enums\QualityGrade;
use App\Filament\Schemas\ProductVariantsSection;
use App\Filament\Vendor\Resources\ProductResource\Pages;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $navigationLabel = 'My Products';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->ownedBy(auth()->user());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Details')
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                        TextInput::make('brand')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('model_name')
                            ->maxLength(150),
                        Select::make('quality_grade')
                            ->options(QualityGrade::class)
                            ->required(),
                        Select::make('condition_type')
                            ->label('Product Type')
                            ->options(ProductCondition::class)
                            ->default(ProductCondition::Refurbished)
                            ->required(),
                        TextInput::make('warranty_months')
                            ->numeric()
                            ->default(6)
                            ->minValue(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Active Listing')
                            ->default(true),
                        Textarea::make('condition_notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Pricing & Inventory')
                    ->columns(3)
                    ->schema([
                        TextInput::make('price')
                            ->numeric()
                            ->prefix('₹')
                            ->required(),
                        TextInput::make('compare_at_price')
                            ->numeric()
                            ->prefix('₹'),
                        TextInput::make('stock_quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(0)
                            ->required(),
                    ]),

                Section::make('Specifications & Media')
                    ->schema([
                        KeyValue::make('specs')
                            ->keyLabel('Specification')
                            ->valueLabel('Value'),
                        FileUpload::make('images')
                            ->multiple()
                            ->image()
                            ->directory('products')
                            ->reorderable(),
                    ]),

                ProductVariantsSection::make(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('condition_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('INR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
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
}

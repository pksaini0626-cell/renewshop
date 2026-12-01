<?php

namespace App\Filament\Vendor\Resources;

use App\Enums\InquiryStatus;
use App\Filament\Vendor\Resources\InquiryResource\Pages;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $navigationLabel = 'My Leads';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->ownedBy(auth()->user())
            ->with(['product.category']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Information')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('product_id')
                            ->label('Product ID'),
                        TextEntry::make('product.title')
                            ->label('Product Name')
                            ->placeholder('N/A'),
                        TextEntry::make('product.category.name')
                            ->label('Category')
                            ->placeholder('N/A'),
                        TextEntry::make('variant_summary')
                            ->label('Selected Variant')
                            ->placeholder('Base Configuration'),
                    ]),

                Section::make('Lead Details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('customer_name')
                            ->label('Customer Name'),
                        TextEntry::make('phone')
                            ->label('Phone'),
                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('N/A'),
                        TextEntry::make('quantity')
                            ->label('Quantity'),
                        TextEntry::make('city')
                            ->label('City')
                            ->placeholder('N/A'),
                        TextEntry::make('state')
                            ->label('State')
                            ->placeholder('N/A'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('created_at')
                            ->label('Received At')
                            ->dateTime(),
                        TextEntry::make('message')
                            ->label('Inquiry Message')
                            ->columnSpanFull()
                            ->placeholder('No message provided.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.title')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->limit(35),
                Tables\Columns\TextColumn::make('product.category.name')
                    ->label('Category')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('variant_summary')
                    ->label('Variant')
                    ->placeholder('-')
                    ->limit(28)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(InquiryStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInquiries::route('/'),
            'view' => Pages\ViewInquiry::route('/{record}'),
        ];
    }
}

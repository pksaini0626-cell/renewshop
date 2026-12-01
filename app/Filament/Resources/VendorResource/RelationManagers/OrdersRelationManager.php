<?php

namespace App\Filament\Resources\VendorResource\RelationManagers;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'Procurement Orders';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('order_number')
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('product.title')
                    ->limit(30),

                TextColumn::make('quantity'),

                TextColumn::make('total_amount')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->badge(),

                TextColumn::make('procurement_status')
                    ->badge(),

                TextColumn::make('order_status')
                    ->badge(),

                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('open_order')
                    ->label('View Order')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}

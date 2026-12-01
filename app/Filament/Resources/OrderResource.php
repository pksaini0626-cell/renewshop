<?php

namespace App\Filament\Resources;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProcurementStatus;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\Product;
use App\Rules\IndianPhone;
use App\Rules\IndianPincode;
use App\Rules\IndianState;
use App\Services\ContactLinkService;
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
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Sales & Operations';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function getNavigationBadge(): ?string
    {
        $count = Order::query()
            ->whereIn('order_status', [
                OrderStatus::Pending->value,
                OrderStatus::Confirmed->value,
                OrderStatus::Packed->value,
            ])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        $recalculateTotal = static function (Get $get, Set $set): void {
            $qty = max(1, (int) ($get('quantity') ?? 1));
            $unitPrice = (float) ($get('unit_price') ?? 0);
            $set('total_amount', number_format($qty * $unitPrice, 2, '.', ''));
        };

        return $schema->components([
            Section::make('Order & 100% Prepaid Policy (No COD)')
                ->columns(3)
                ->schema([
                    TextInput::make('order_number')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Auto-generated (RNS-...)'),

                    Select::make('product_id')
                        ->relationship('product', 'title')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state) use ($recalculateTotal): void {
                            if (blank($state)) {
                                return;
                            }

                            $product = Product::query()->find($state);
                            if ($product !== null) {
                                $set('vendor_id', $product->vendor_id);
                                $set('unit_price', number_format((float) $product->price, 2, '.', ''));
                                $recalculateTotal($get, $set);
                            }
                        }),

                    Select::make('vendor_id')
                        ->label('B2B Procurement Vendor')
                        ->relationship('vendor', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    TextInput::make('quantity')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->default(1)
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated($recalculateTotal),

                    TextInput::make('unit_price')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('₹')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated($recalculateTotal),

                    TextInput::make('total_amount')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('₹')
                        ->required(),

                    Select::make('payment_method')
                        ->options(Order::paymentMethodOptions())
                        ->default(Order::PAYMENT_METHOD_PREPAID_ONLINE)
                        ->required()
                        ->native(false),

                    Select::make('payment_status')
                        ->options(PaymentStatus::class)
                        ->default(PaymentStatus::Pending)
                        ->required()
                        ->native(false),

                    TextInput::make('payment_reference')
                        ->label('UPI / Bank Reference')
                        ->maxLength(255)
                        ->placeholder('UTR / Transaction ID'),

                    DateTimePicker::make('paid_at')
                        ->seconds(false),
                ]),

            Section::make('Customer & Indian Shipping Address')
                ->columns(3)
                ->schema([
                    TextInput::make('customer_name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('customer_email')
                        ->email()
                        ->required()
                        ->maxLength(255),

                    TextInput::make('customer_phone')
                        ->tel()
                        ->required()
                        ->maxLength(20)
                        ->rule(new IndianPhone),

                    TextInput::make('shipping_address_line1')
                        ->label('Address Line 1')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(2),

                    TextInput::make('shipping_address_line2')
                        ->label('Address Line 2 / Landmark')
                        ->maxLength(255),

                    TextInput::make('shipping_city')
                        ->label('City')
                        ->required()
                        ->maxLength(100),

                    Select::make('shipping_state')
                        ->label('State / UT (India)')
                        ->options(IndianState::options())
                        ->searchable()
                        ->required(),

                    TextInput::make('shipping_pincode')
                        ->label('PIN Code')
                        ->required()
                        ->maxLength(10)
                        ->rule(new IndianPincode),
                ]),

            Section::make('B2B Procurement & Self-Dispatch (Delhi Hub)')
                ->columns(2)
                ->schema([
                    Select::make('procurement_status')
                        ->options(ProcurementStatus::class)
                        ->default(ProcurementStatus::PendingProcurement)
                        ->required()
                        ->native(false),

                    Select::make('order_status')
                        ->options(OrderStatus::class)
                        ->default(OrderStatus::Pending)
                        ->required()
                        ->native(false),

                    TextInput::make('courier_name')
                        ->maxLength(100)
                        ->placeholder('Self-Dispatch / Delhivery / BlueDart'),

                    TextInput::make('tracking_number')
                        ->maxLength(100),

                    DateTimePicker::make('dispatched_at')
                        ->seconds(false),

                    DateTimePicker::make('delivered_at')
                        ->seconds(false),

                    Textarea::make('admin_notes')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('medium'),

                TextColumn::make('customer_name')
                    ->searchable()
                    ->description(fn (Order $record): string => "{$record->customer_phone} · {$record->shipping_city}, {$record->shipping_pincode}"),

                TextColumn::make('product.title')
                    ->label('Device')
                    ->limit(28)
                    ->description(fn (Order $record): ?string => $record->variant_summary)
                    ->searchable(),

                TextColumn::make('vendor.name')
                    ->label('B2B Vendor')
                    ->placeholder('Unassigned')
                    ->toggleable(),

                TextColumn::make('quantity')
                    ->label('Qty')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Prepaid')
                    ->badge()
                    ->sortable(),

                TextColumn::make('procurement_status')
                    ->label('Procurement')
                    ->badge()
                    ->sortable(),

                TextColumn::make('order_status')
                    ->label('Order')
                    ->badge()
                    ->sortable(),

                TextColumn::make('tracking_number')
                    ->copyable()
                    ->placeholder('Pending')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Placed')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->options(PaymentStatus::class),

                SelectFilter::make('procurement_status')
                    ->options(ProcurementStatus::class),

                SelectFilter::make('order_status')
                    ->options(OrderStatus::class),

                SelectFilter::make('vendor_id')
                    ->label('B2B Vendor')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload(),

                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('verify_prepaid')
                    ->label('Verify Paid')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->color('success')
                    ->visible(fn (Order $record): bool => $record->payment_status !== PaymentStatus::Paid && ! $record->trashed())
                    ->fillForm(fn (Order $record): array => [
                        'payment_reference' => $record->payment_reference,
                        'paid_at' => $record->paid_at ?? now(),
                    ])
                    ->schema([
                        TextInput::make('payment_reference')
                            ->label('UPI / Bank Reference')
                            ->required()
                            ->maxLength(255),
                        DateTimePicker::make('paid_at')
                            ->required()
                            ->seconds(false),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $updates = [
                            'payment_status' => PaymentStatus::Paid,
                            'payment_reference' => $data['payment_reference'],
                            'paid_at' => $data['paid_at'],
                        ];

                        if ($record->order_status === OrderStatus::Pending) {
                            $updates['order_status'] = OrderStatus::Confirmed;
                        }

                        $record->update($updates);

                        Notification::make()
                            ->success()
                            ->title("Prepaid payment verified for {$record->order_number}")
                            ->send();
                    }),

                Action::make('update_procurement')
                    ->label('Procurement')
                    ->icon(Heroicon::OutlinedCube)
                    ->color('info')
                    ->visible(fn (Order $record): bool => ! $record->trashed())
                    ->fillForm(fn (Order $record): array => [
                        'vendor_id' => $record->vendor_id,
                        'procurement_status' => $record->procurement_status,
                    ])
                    ->schema([
                        Select::make('vendor_id')
                            ->label('B2B Vendor')
                            ->relationship('vendor', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('procurement_status')
                            ->options(ProcurementStatus::class)
                            ->required()
                            ->native(false),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update($data);

                        Notification::make()
                            ->success()
                            ->title('Procurement stage updated')
                            ->send();
                    }),

                Action::make('dispatch_order')
                    ->label('Dispatch')
                    ->icon(Heroicon::OutlinedTruck)
                    ->color('warning')
                    ->visible(fn (Order $record): bool => $record->canBeDispatched() && $record->order_status !== OrderStatus::Shipped && $record->order_status !== OrderStatus::Delivered && ! $record->trashed())
                    ->fillForm(fn (Order $record): array => [
                        'courier_name' => $record->courier_name ?: 'Delhi Hub Dispatch',
                        'tracking_number' => $record->tracking_number,
                    ])
                    ->schema([
                        TextInput::make('courier_name')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('tracking_number')
                            ->required()
                            ->maxLength(100),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update([
                            'courier_name' => $data['courier_name'],
                            'tracking_number' => $data['tracking_number'],
                            'order_status' => OrderStatus::Shipped,
                            'dispatched_at' => now(),
                        ]);

                        Notification::make()
                            ->success()
                            ->title("Order {$record->order_number} marked as shipped")
                            ->send();
                    }),

                Action::make('mark_delivered')
                    ->label('Delivered')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record): bool => $record->order_status === OrderStatus::Shipped && ! $record->trashed())
                    ->action(function (Order $record): void {
                        $record->update([
                            'order_status' => OrderStatus::Delivered,
                            'delivered_at' => now(),
                        ]);

                        Notification::make()
                            ->success()
                            ->title("Order {$record->order_number} marked as delivered")
                            ->send();
                    }),

                Action::make('whatsapp_customer')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(function (Order $record): string {
                        $message = "Hi {$record->customer_name}, update regarding your RenewShop 100% prepaid order {$record->order_number} (Rs. ".number_format((float) $record->total_amount, 2).').';

                        return app(ContactLinkService::class)->customerWhatsAppUrl($record->customer_phone, $message);
                    }, shouldOpenInNewTab: true),

                Action::make('call_customer')
                    ->label('Call')
                    ->icon(Heroicon::OutlinedPhone)
                    ->color('info')
                    ->url(fn (Order $record): string => app(ContactLinkService::class)->customerCallUrl($record->customer_phone)),

                ViewAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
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

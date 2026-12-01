<?php

namespace App\Filament\Resources;

use App\Enums\InquiryStatus;
use App\Filament\Resources\InquiryResource\Pages;
use App\Models\Inquiry;
use App\Rules\IndianPhone;
use App\Rules\IndianState;
use App\Services\ContactLinkService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Sales & Operations';

    protected static ?string $navigationLabel = 'Inquiries / Leads';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'customer_name';

    public static function getNavigationBadge(): ?string
    {
        $count = Inquiry::query()->where('status', InquiryStatus::New->value)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['vendor', 'product.category']);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Vendor & Product Attribution')
                ->columns(3)
                ->schema([
                    TextEntry::make('vendor_id')
                        ->label('Vendor ID')
                        ->placeholder('N/A'),
                    TextEntry::make('vendor.name')
                        ->label('Vendor Name')
                        ->placeholder('Unassigned'),
                    TextEntry::make('vendor.company_name')
                        ->label('Vendor Company')
                        ->placeholder('N/A'),
                    TextEntry::make('product_id')
                        ->label('Product ID')
                        ->placeholder('N/A'),
                    TextEntry::make('product.title')
                        ->label('Product Name')
                        ->placeholder('General Inquiry'),
                    TextEntry::make('product.category.name')
                        ->label('Category')
                        ->placeholder('N/A'),
                    TextEntry::make('variant_summary')
                        ->label('Selected Variant')
                        ->placeholder('Base Configuration'),
                ]),

            Section::make('Lead Details')
                ->columns(3)
                ->schema([
                    TextEntry::make('customer_name')
                        ->label('Customer Name'),
                    TextEntry::make('phone')
                        ->label('Phone')
                        ->copyable(),
                    TextEntry::make('email')
                        ->label('Email')
                        ->placeholder('N/A')
                        ->copyable(),
                    TextEntry::make('city')
                        ->label('City')
                        ->placeholder('N/A'),
                    TextEntry::make('state')
                        ->label('State')
                        ->placeholder('N/A'),
                    TextEntry::make('quantity')
                        ->label('Quantity'),
                    TextEntry::make('status')
                        ->badge(),
                    TextEntry::make('created_at')
                        ->label('Received At')
                        ->dateTime(),
                    TextEntry::make('updated_at')
                        ->label('Updated At')
                        ->dateTime(),
                    TextEntry::make('message')
                        ->label('Message')
                        ->columnSpanFull()
                        ->placeholder('No message provided.'),
                    TextEntry::make('admin_notes')
                        ->label('Admin Notes')
                        ->columnSpanFull()
                        ->placeholder('None'),
                ]),
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Customer & Inquiry Details')
                ->columns(2)
                ->schema([
                    TextInput::make('customer_name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('phone')
                        ->tel()
                        ->required()
                        ->maxLength(20)
                        ->rule(new IndianPhone),

                    TextInput::make('email')
                        ->email()
                        ->maxLength(255),

                    Select::make('product_id')
                        ->relationship('product', 'title')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    TextInput::make('city')
                        ->maxLength(100),

                    Select::make('state')
                        ->options(IndianState::options())
                        ->searchable()
                        ->nullable(),

                    TextInput::make('quantity')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->default(1)
                        ->required(),

                    Textarea::make('message')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

            Section::make('Lead Status & Delhi Team Follow-up')
                ->columns(2)
                ->schema([
                    Select::make('status')
                        ->options(InquiryStatus::class)
                        ->default(InquiryStatus::New)
                        ->required()
                        ->native(false),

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
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),

                TextColumn::make('vendor_id')
                    ->label('Vendor ID')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('vendor.name')
                    ->label('Vendor Name')
                    ->description(fn (Inquiry $record): ?string => $record->vendor?->company_name)
                    ->placeholder('Unassigned')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product_id')
                    ->label('Product ID')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('product.title')
                    ->label('Product Name')
                    ->placeholder('General Inquiry')
                    ->limit(32)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product.category.name')
                    ->label('Category')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('variant_summary')
                    ->label('Variant')
                    ->placeholder('-')
                    ->limit(28)
                    ->toggleable(),

                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn (Inquiry $record): ?string => $record->email),

                TextColumn::make('phone')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('quantity')
                    ->sortable(),

                TextColumn::make('city')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('state')
                    ->toggleable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(InquiryStatus::class),
                SelectFilter::make('vendor_id')
                    ->label('Vendor')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('whatsapp_customer')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(function (Inquiry $record): string {
                        $device = $record->product?->title ? " for {$record->product->title}" : '';
                        $message = "Hi {$record->customer_name}, thanks for your RenewShop inquiry (#{$record->id}){$device}. How can our Delhi team help you?";

                        return app(ContactLinkService::class)->customerWhatsAppUrl($record->phone, $message);
                    }, shouldOpenInNewTab: true),

                Action::make('call_customer')
                    ->label('Call')
                    ->icon(Heroicon::OutlinedPhone)
                    ->color('info')
                    ->url(fn (Inquiry $record): string => app(ContactLinkService::class)->customerCallUrl($record->phone)),

                Action::make('update_status')
                    ->label('Status')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->fillForm(fn (Inquiry $record): array => [
                        'status' => $record->status,
                        'admin_notes' => $record->admin_notes,
                    ])
                    ->schema([
                        Select::make('status')
                            ->options(InquiryStatus::class)
                            ->required()
                            ->native(false),
                        Textarea::make('admin_notes')
                            ->rows(3),
                    ])
                    ->action(function (Inquiry $record, array $data): void {
                        $record->update($data);

                        Notification::make()
                            ->success()
                            ->title('Inquiry status updated')
                            ->send();
                    }),

                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInquiries::route('/'),
            'create' => Pages\CreateInquiry::route('/create'),
            'view' => Pages\ViewInquiry::route('/{record}'),
            'edit' => Pages\EditInquiry::route('/{record}/edit'),
        ];
    }
}

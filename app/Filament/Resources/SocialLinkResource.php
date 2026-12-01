<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialLinkResource\Pages;
use App\Models\SocialLink;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing & SEO';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'platform';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Social Profile Link')
                ->description('Keep inactive until the social account is ready. Only active links with a URL are shown publicly.')
                ->columns(2)
                ->schema([
                    Select::make('platform')
                        ->options(SocialLink::platformOptions())
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->native(false),

                    TextInput::make('label')
                        ->maxLength(100)
                        ->placeholder('e.g. Instagram'),

                    TextInput::make('url')
                        ->label('Profile URL')
                        ->url()
                        ->maxLength(255)
                        ->placeholder('https://instagram.com/renewshop.in')
                        ->required(fn (Get $get): bool => (bool) $get('is_active'))
                        ->columnSpanFull(),

                    TextInput::make('sort_order')
                        ->numeric()
                        ->integer()
                        ->default(0)
                        ->required(),

                    Toggle::make('is_active')
                        ->label('Active on Storefront')
                        ->default(false)
                        ->inline(false)
                        ->helperText('Requires a valid Profile URL to appear on the storefront and Organization JSON-LD.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('platform')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => SocialLink::platformOptions()[$state] ?? ucfirst($state))
                    ->sortable(),

                TextColumn::make('label')
                    ->placeholder('Default')
                    ->searchable(),

                TextColumn::make('url')
                    ->placeholder('Not configured yet')
                    ->copyable()
                    ->limit(45),

                TextColumn::make('sort_order')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->disabled(fn (SocialLink $record): bool => blank($record->url)),

                TextColumn::make('updated_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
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
            'index' => Pages\ListSocialLinks::route('/'),
            'create' => Pages\CreateSocialLink::route('/create'),
            'edit' => Pages\EditSocialLink::route('/{record}/edit'),
        ];
    }
}

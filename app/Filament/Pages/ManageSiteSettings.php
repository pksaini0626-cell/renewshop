<?php

namespace App\Filament\Pages;

use App\Models\Concerns\HasSeoMetadata;
use App\Models\SiteSetting;
use App\Rules\IndianPhone;
use App\Services\SiteSettingsService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing & SEO';

    protected static ?string $navigationLabel = 'Site, Contact & SEO';

    protected static ?string $title = 'Site, Contact & SEO Settings';

    protected static ?string $slug = 'site-settings';

    protected static ?int $navigationSort = 2;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(SiteSettingsService $settings): void
    {
        $seo = $settings->seoDefaults();

        $this->form->fill([
            'brand_name' => $settings->brandName(),
            'brand_tagline' => $settings->brandTagline(),
            'base_city' => $settings->baseCity(),
            'base_country' => $settings->baseCountry(),
            'whatsapp_number' => $settings->whatsappNumber(),
            'call_number' => $settings->callNumber(),
            'support_email' => $settings->supportEmail(),
            'prepaid_notice' => $settings->prepaidNotice(),
            'seo_default_title' => $seo['default_title'],
            'seo_default_description' => $seo['default_description'],
            'seo_default_og_image' => $seo['default_og_image'],
            'seo_default_robots' => $seo['default_robots'],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Brand & Delhi Base Location')
                    ->columns(2)
                    ->schema([
                        TextInput::make('brand_name')
                            ->required()
                            ->maxLength(120),

                        TextInput::make('brand_tagline')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('base_city')
                            ->label('Dispatch Hub City')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('base_country')
                            ->label('Service Region')
                            ->required()
                            ->maxLength(100),
                    ]),

                Section::make('WhatsApp & Phone Call Conversion')
                    ->description('Primary customer inquiry and prepaid order confirmation channels.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('whatsapp_number')
                            ->label('WhatsApp Number (India)')
                            ->tel()
                            ->required()
                            ->rule(new IndianPhone)
                            ->helperText('Default: 7900040080'),

                        TextInput::make('call_number')
                            ->label('Phone Call Number (India)')
                            ->tel()
                            ->required()
                            ->rule(new IndianPhone)
                            ->helperText('Default: 7900040080'),

                        TextInput::make('support_email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                    ]),

                Section::make('100% Prepaid & Self-Shipping Policy')
                    ->schema([
                        Textarea::make('prepaid_notice')
                            ->label('Prepaid Policy Notice (No COD)')
                            ->rows(3)
                            ->required()
                            ->helperText('Shown on product pages and prepaid order request summaries.'),
                    ]),

                Section::make('Global Default SEO Metadata')
                    ->description('Used as fallbacks whenever a category or product does not override SEO fields.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('seo_default_title')
                            ->label('Default Meta Title')
                            ->required()
                            ->maxLength(255),

                        Select::make('seo_default_robots')
                            ->label('Default Robots Directive')
                            ->options(HasSeoMetadata::robotsOptions())
                            ->required()
                            ->native(false),

                        TextInput::make('seo_default_og_image')
                            ->label('Default OpenGraph Image')
                            ->maxLength(255)
                            ->placeholder('/images/renewshop-og.jpg')
                            ->columnSpanFull(),

                        Textarea::make('seo_default_description')
                            ->label('Default Meta Description')
                            ->rows(3)
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save Settings')
                            ->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $definitions = [
            'brand_name' => [SiteSetting::GROUP_GENERAL, 'text', 'Brand Name'],
            'brand_tagline' => [SiteSetting::GROUP_GENERAL, 'text', 'Brand Tagline'],
            'base_city' => [SiteSetting::GROUP_CONTACT, 'text', 'Base City'],
            'base_country' => [SiteSetting::GROUP_CONTACT, 'text', 'Country / Service Region'],
            'whatsapp_number' => [SiteSetting::GROUP_CONTACT, 'tel', 'WhatsApp Number'],
            'call_number' => [SiteSetting::GROUP_CONTACT, 'tel', 'Phone Call Number'],
            'support_email' => [SiteSetting::GROUP_CONTACT, 'email', 'Support Email'],
            'prepaid_notice' => [SiteSetting::GROUP_POLICY, 'textarea', '100% Prepaid Policy Notice'],
            'seo_default_title' => [SiteSetting::GROUP_SEO, 'text', 'Default Meta Title'],
            'seo_default_description' => [SiteSetting::GROUP_SEO, 'textarea', 'Default Meta Description'],
            'seo_default_og_image' => [SiteSetting::GROUP_SEO, 'text', 'Default OG Image'],
            'seo_default_robots' => [SiteSetting::GROUP_SEO, 'text', 'Default Robots Directive'],
        ];

        $state['whatsapp_number'] = IndianPhone::normalize($state['whatsapp_number']) ?? $state['whatsapp_number'];
        $state['call_number'] = IndianPhone::normalize($state['call_number']) ?? $state['call_number'];

        DB::transaction(function () use ($state, $definitions): void {
            foreach ($definitions as $key => [$group, $type, $label]) {
                SiteSetting::setValue($key, $state[$key] ?? null, [
                    'group' => $group,
                    'type' => $type,
                    'label' => $label,
                ]);
            }
        });

        Notification::make()
            ->success()
            ->title('Site, contact & SEO settings saved')
            ->send();
    }
}

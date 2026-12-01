<?php

namespace App\Filament\Schemas;

use App\Models\Concerns\HasSeoMetadata;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

class SeoFields
{
    /**
     * Shared customizable SEO & OpenGraph form fields for indexable models.
     *
     * @return array<int, Component>
     */
    public static function make(): array
    {
        return [
            TextInput::make('meta_title')
                ->label('Meta Title')
                ->maxLength(255)
                ->helperText('Recommended: 50-60 characters. Leave blank for automatic SEO title.'),

            Textarea::make('meta_description')
                ->label('Meta Description')
                ->rows(3)
                ->maxLength(500)
                ->helperText('Recommended: 120-160 characters for Google search snippets.')
                ->columnSpanFull(),

            TextInput::make('canonical_url')
                ->label('Canonical URL')
                ->url()
                ->maxLength(255)
                ->placeholder('https://renewshop.in/...')
                ->helperText('Optional override. Leave blank to auto-generate from the item slug.'),

            Select::make('robots')
                ->label('Robots Directive')
                ->options(HasSeoMetadata::robotsOptions())
                ->placeholder('Use Global Default (index, follow)')
                ->native(false),

            TextInput::make('og_title')
                ->label('OpenGraph Title')
                ->maxLength(255)
                ->helperText('Falls back to Meta Title when left blank.'),

            TextInput::make('og_image')
                ->label('OpenGraph Image URL / Path')
                ->maxLength(255)
                ->placeholder('/images/renewshop-og.jpg'),

            Textarea::make('og_description')
                ->label('OpenGraph Description')
                ->rows(2)
                ->maxLength(500)
                ->helperText('Falls back to Meta Description when left blank.')
                ->columnSpanFull(),
        ];
    }
}

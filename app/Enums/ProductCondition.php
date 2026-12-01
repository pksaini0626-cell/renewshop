<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProductCondition: string implements HasColor, HasLabel
{
    case Refurbished = 'refurbished';
    case OpenBox = 'openbox';
    case New = 'new';

    public function getLabel(): string
    {
        return match ($this) {
            self::Refurbished => 'Refurbished',
            self::OpenBox => 'Open Box',
            self::New => 'Brand New / New',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Refurbished => 'info',
            self::OpenBox => 'warning',
            self::New => 'success',
        };
    }
}

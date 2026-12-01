<?php

namespace App\Enums;

use App\Enums\Concerns\HasEnumOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum QualityGrade: string implements HasColor, HasLabel
{
    use HasEnumOptions;

    case GradeA = 'grade_a';
    case Superb = 'superb';
    case Good = 'good';

    public function getLabel(): string
    {
        return match ($this) {
            self::GradeA => 'Grade A (Mint)',
            self::Superb => 'Superb',
            self::Good => 'Good',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::GradeA => 'success',
            self::Superb => 'info',
            self::Good => 'warning',
        };
    }
}

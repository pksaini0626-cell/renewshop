<?php

namespace App\Enums\Concerns;

trait HasEnumOptions
{
    /**
     * Get key-value pairs of enum values to human-readable labels.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = (string) $case->getLabel();
        }

        return $options;
    }

    /**
     * Get all raw string values defined by this enum.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

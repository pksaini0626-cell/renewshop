<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IndianState implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (self::normalize($value) === null) {
            $fail('RenewShop serves India-only customers. Please select a valid Indian state or union territory.');
        }
    }

    /**
     * Key-value map of canonical Indian States & Union Territories for form selects.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $states = config('renewshop.indian_states', []);

        return array_combine($states, $states);
    }

    /**
     * Normalize an Indian state/UT name to its canonical configured spelling.
     */
    public static function normalize(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = preg_replace('/\s+/', ' ', trim($value)) ?? '';

        if ($trimmed === '') {
            return null;
        }

        $lower = strtolower($trimmed);
        $aliases = config('renewshop.indian_state_aliases', []);

        if (isset($aliases[$lower])) {
            return $aliases[$lower];
        }

        foreach (config('renewshop.indian_states', []) as $state) {
            if (strtolower($state) === $lower) {
                return $state;
            }
        }

        return null;
    }
}

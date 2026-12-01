<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IndianPincode implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (self::normalize($value) === null) {
            $fail('Please enter a valid 6-digit Indian PIN code.');
        }
    }

    /**
     * Normalize and validate a 6-digit Indian PIN code.
     */
    public static function normalize(mixed $value): ?string
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }

        $normalized = preg_replace('/\s+/', '', trim((string) $value)) ?? '';

        if (preg_match('/^[1-9][0-9]{5}$/', $normalized) !== 1) {
            return null;
        }

        return $normalized;
    }
}

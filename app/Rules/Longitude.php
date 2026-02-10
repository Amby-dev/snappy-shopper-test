<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Longitude implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_numeric($value) || $value < -180 || $value > 180) {
            $fail('The :attribute must be a valid longitude between -180 and 180.');
        }
    }
}

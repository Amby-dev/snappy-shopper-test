<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Latitude implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_numeric($value) || $value < -90 || $value > 90) {
            $fail('The :attribute must be a valid latitude between -90 and 90.');
        }
    }
}

<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Telefono implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^[0-9+\-\s()]{4,20}$/', (string) $value)) {
            $fail('El campo :attribute solo puede tener números, espacios y los signos + - ( ), entre 4 y 20 caracteres.');
        }
    }
}

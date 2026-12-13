<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Textos como barrio, dirección o referencia: letras, números y signos de puntuación comunes. */
class TextoLimpio implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $texto = (string) $value;

        if (!preg_match('/^[\p{L}\p{N}\s.,\'’\-\/#°ºª()&:;]+$/u', $texto)) {
            $fail('El campo :attribute tiene caracteres que no se permiten.');
            return;
        }
        if (preg_match('/(\p{L})\1{3,}/iu', $texto)) {
            $fail('El campo :attribute tiene una letra repetida demasiadas veces. Revise la ortografía.');
        }
    }
}

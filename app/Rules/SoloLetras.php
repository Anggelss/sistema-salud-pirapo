<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Nombres y apellidos: solo letras (con tildes), espacios, punto, apóstrofe y guion. */
class SoloLetras implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $texto = (string) $value;

        if (!preg_match('/^\p{L}[\p{L}\s\'’.\-]*$/u', $texto)) {
            $fail('El campo :attribute solo puede tener letras: sin números ni símbolos.');
            return;
        }
        if (mb_strlen(preg_replace('/[^\p{L}]/u', '', $texto)) < 2) {
            $fail('El campo :attribute es demasiado corto.');
            return;
        }
        // Una misma letra tres veces seguidas casi siempre es un error de tipeo (ej. "JUAAAN")
        if (preg_match('/(\p{L})\1{2,}/iu', $texto)) {
            $fail('El campo :attribute tiene una letra repetida demasiadas veces. Revise la ortografía.');
        }
    }
}

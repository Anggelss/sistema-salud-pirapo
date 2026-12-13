<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Ayudas para dejar los datos escritos de forma uniforme y correcta. */
class Texto
{
    /** MAYÚSCULAS y sin espacios de más: "  juan   pérez " => "JUAN PÉREZ" */
    public static function mayus(?string $valor): ?string
    {
        if ($valor === null) {
            return null;
        }
        return mb_strtoupper(preg_replace('/\s+/u', ' ', trim($valor)), 'UTF-8');
    }

    /** Para comparar sin importar tildes ni mayúsculas: "Pirapó" y "PIRAPO" dan la misma clave. */
    public static function clave(string $valor): string
    {
        return mb_strtoupper(Str::ascii(preg_replace('/\s+/u', ' ', trim($valor))), 'UTF-8');
    }

    /** Devuelve el valor tal como figura en el catálogo (con sus tildes), o null si no existe. */
    public static function enCatalogo(?string $valor, array $catalogo): ?string
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }
        $buscada = self::clave($valor);
        foreach ($catalogo as $oficial) {
            if (self::clave($oficial) === $buscada) {
                return $oficial;
            }
        }
        return null;
    }

    /** Lo más parecido que hay en el catálogo, para decir "¿Quiso decir…?" (null si nada se parece). */
    public static function sugerencia(string $valor, array $catalogo): ?string
    {
        $buscada = self::clave($valor);
        $mejor = null;
        $mejorDistancia = PHP_INT_MAX;

        foreach ($catalogo as $oficial) {
            $distancia = levenshtein($buscada, self::clave($oficial));
            if ($distancia < $mejorDistancia) {
                $mejorDistancia = $distancia;
                $mejor = $oficial;
            }
        }

        $limite = max(2, intdiv(mb_strlen($buscada), 3));
        return $mejorDistancia <= $limite ? $mejor : null;
    }
}

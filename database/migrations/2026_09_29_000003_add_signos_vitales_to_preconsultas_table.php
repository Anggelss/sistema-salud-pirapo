<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Signos vitales y datos de embarazo de la Preconsulta (manual HIS). Solo agrega lo que falte. */
    private function columnas(): array
    {
        return [
            'embarazada' => fn (Blueprint $t) => $t->string('embarazada')->nullable(),                  // Sí / No
            'fum' => fn (Blueprint $t) => $t->date('fum')->nullable(),                                  // fecha de última menstruación
            'semanas_gestacion' => fn (Blueprint $t) => $t->unsignedTinyInteger('semanas_gestacion')->nullable(),
            'frecuencia_respiratoria' => fn (Blueprint $t) => $t->unsignedSmallInteger('frecuencia_respiratoria')->nullable(),
            'pulso' => fn (Blueprint $t) => $t->unsignedSmallInteger('pulso')->nullable(),
            'circunferencia_abdominal' => fn (Blueprint $t) => $t->decimal('circunferencia_abdominal', 5, 1)->nullable(),
            'imc' => fn (Blueprint $t) => $t->decimal('imc', 4, 1)->nullable(),
        ];
    }

    public function up(): void
    {
        Schema::table('preconsultas', function (Blueprint $table) {
            foreach ($this->columnas() as $nombre => $definir) {
                if (!Schema::hasColumn('preconsultas', $nombre)) {
                    $definir($table);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('preconsultas', function (Blueprint $table) {
            $existentes = array_filter(array_keys($this->columnas()), fn ($c) => Schema::hasColumn('preconsultas', $c));
            if ($existentes) {
                $table->dropColumn($existentes);
            }
        });
    }
};

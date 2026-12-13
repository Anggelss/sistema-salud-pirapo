<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Campos de la Consulta médica (manual HIS). Solo agrega lo que falte. */
    private function columnas(): array
    {
        return [
            'historia_actual' => fn (Blueprint $t) => $t->text('historia_actual')->nullable(),
            'impresion_diagnostica' => fn (Blueprint $t) => $t->text('impresion_diagnostica')->nullable(),
            'evolucion' => fn (Blueprint $t) => $t->text('evolucion')->nullable(),            // evolución / examen físico
            'nombre_diagnostico' => fn (Blueprint $t) => $t->string('nombre_diagnostico')->nullable(),
        ];
    }

    public function up(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            foreach ($this->columnas() as $nombre => $definir) {
                if (!Schema::hasColumn('consultas', $nombre)) {
                    $definir($table);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            $existentes = array_filter(array_keys($this->columnas()), fn ($c) => Schema::hasColumn('consultas', $c));
            if ($existentes) {
                $table->dropColumn($existentes);
            }
        });
    }
};

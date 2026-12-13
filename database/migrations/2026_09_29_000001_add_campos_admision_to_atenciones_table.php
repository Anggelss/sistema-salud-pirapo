<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atenciones', function (Blueprint $table) {
            $table->unsignedInteger('orden')->default(0);      // número de orden de admisión del día
            // ¿Viene referido de otro establecimiento?
            $table->boolean('viene_referido')->default(false);
            $table->string('referido_region')->nullable();
            $table->string('referido_distrito')->nullable();
            $table->string('referido_establecimiento')->nullable();
            // Acompañante (pacientes menores de edad)
            $table->string('tipo_acompanante')->nullable();
            $table->string('cedula_acompanante')->nullable();
            $table->string('nombre_acompanante')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('atenciones', function (Blueprint $table) {
            $table->dropColumn(['orden', 'viene_referido', 'referido_region', 'referido_distrito',
                'referido_establecimiento', 'tipo_acompanante', 'cedula_acompanante', 'nombre_acompanante']);
        });
    }
};

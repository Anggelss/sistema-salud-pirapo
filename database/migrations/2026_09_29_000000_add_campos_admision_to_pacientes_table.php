<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            // El mismo número puede existir como cédula y como pasaporte: la identidad es (tipo + número)
            $table->dropUnique(['numero_documento']);
            $table->unique(['tipo_documento', 'numero_documento']);

            $table->boolean('paciente_desconocido')->default(false);

            // Lugar de nacimiento y estado conyugal
            $table->string('pais_nacimiento')->default('PARAGUAY');
            $table->string('departamento_nacimiento')->nullable();
            $table->string('distrito_nacimiento')->nullable();
            $table->string('estado_conyugal')->nullable();

            // Residencia habitual (extras)
            $table->string('area')->nullable();            // Urbana / Rural
            $table->string('numero_casa')->nullable();
            $table->string('referencia')->nullable();
            $table->string('sector')->nullable();
            $table->string('manzana')->nullable();
            $table->string('residencia_ocasional')->nullable();

            // Contacto
            $table->string('telefono_alternativo')->nullable();
            $table->string('email')->nullable();

            // Privacidad y datos sociales (opcionales)
            $table->boolean('proteccion_privacidad')->default(false);
            $table->string('codigo_privacidad')->nullable();   // iniciales + día y mes de nacimiento, ej. RNGD0401
            $table->string('pueblo_indigena')->nullable();
            $table->string('nivel_educativo')->nullable();
            $table->string('situacion_laboral')->nullable();
            $table->string('ocupacion')->nullable();
            $table->string('profesion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropUnique(['tipo_documento', 'numero_documento']);
            $table->dropColumn(['paciente_desconocido', 'pais_nacimiento', 'departamento_nacimiento', 'distrito_nacimiento',
                'estado_conyugal', 'area', 'numero_casa', 'referencia', 'sector', 'manzana', 'residencia_ocasional',
                'telefono_alternativo', 'email', 'proteccion_privacidad', 'codigo_privacidad', 'pueblo_indigena',
                'nivel_educativo', 'situacion_laboral', 'ocupacion', 'profesion']);
            $table->unique('numero_documento');
        });
    }
};

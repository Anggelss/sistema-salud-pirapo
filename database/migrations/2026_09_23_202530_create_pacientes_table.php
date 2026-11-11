<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            // 1 Cédula, 2 Pasaporte/Extranjero, 3 No tiene (código provisorio, guardado en numero_documento)
            $table->string('tipo_documento')->default('1');
            $table->string('numero_documento')->unique();
            $table->boolean('paciente_desconocido')->default(false);

            $table->string('primer_nombre');
            $table->string('segundo_nombre')->nullable();
            $table->string('primer_apellido');
            $table->string('segundo_apellido')->nullable();
            $table->string('apellido_casada')->nullable();
            $table->date('fecha_nacimiento');
            $table->enum('sexo', ['M', 'F', 'I']);

            // Lugar de nacimiento y nacionalidad
            $table->string('pais_nacimiento')->default('PARAGUAY');
            $table->string('departamento_nacimiento')->nullable();
            $table->string('distrito_nacimiento')->nullable();
            $table->string('nacionalidad')->default('PARAGUAYA');
            $table->string('estado_conyugal')->nullable();

            // Residencia habitual
            $table->string('departamento')->default('ITAPÚA');
            $table->string('distrito')->default('PIRAPÓ');
            $table->string('barrio')->nullable();
            $table->string('direccion')->nullable();
            $table->string('numero_casa')->nullable();
            $table->string('referencia')->nullable();
            $table->string('sector')->nullable();
            $table->string('manzana')->nullable();
            $table->string('residencia_ocasional')->nullable();

            // Contacto
            $table->string('telefono')->nullable();
            $table->string('telefono_alternativo')->nullable();
            $table->string('email')->nullable();

            // Privacidad y datos sociales (opcionales)
            $table->boolean('proteccion_privacidad')->default(false);
            $table->string('codigo_privacidad')->nullable(); // iniciales + día y mes de nacimiento, ej. RNGD0401
            $table->string('pueblo_indigena')->nullable();
            $table->string('nivel_educativo')->nullable();
            $table->string('seguro_medico')->nullable();
            $table->string('situacion_laboral')->nullable();
            $table->string('ocupacion')->nullable();
            $table->string('profesion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
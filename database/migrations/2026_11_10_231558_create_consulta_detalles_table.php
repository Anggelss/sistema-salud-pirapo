<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hasta 6 diagnósticos CIE-10 por consulta
        Schema::create('consulta_diagnosticos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
            $table->string('codigo');
            $table->string('nombre');
            $table->boolean('es_nuevo');
            $table->timestamps();
        });

        // Hasta 12 estudios de laboratorio solicitados
        Schema::create('consulta_estudios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
            $table->string('codigo');
            $table->string('nombre');
            $table->string('nota')->nullable();
            $table->timestamps();
        });

        // Hasta 16 medicamentos o insumos por receta
        Schema::create('consulta_recetas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
            $table->string('codigo');
            $table->string('nombre');
            $table->string('presentacion')->nullable();
            $table->string('concentracion')->nullable();
            $table->string('via');
            $table->string('dosis');
            $table->unsignedSmallInteger('cada_horas');
            $table->unsignedSmallInteger('durante_dias');
            $table->unsignedInteger('cantidad');
            $table->boolean('es_procedimiento')->default(false);
            $table->string('estado_procedimiento')->nullable(); // Solicitado, Iniciar hoy, Realizado
            $table->boolean('dispensado')->default(false);      // lo marca Farmacia
            $table->timestamps();
        });

        // Hasta 6 procedimientos CIE-9
        Schema::create('consulta_procedimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
            $table->string('codigo');
            $table->string('nombre');
            $table->string('nota')->nullable();
            $table->string('estado'); // Realizado, Solicitado, Iniciar hoy
            $table->timestamps();
        });

        // Antecedentes patológicos personales (APP) y familiares (APF): se guarda cada versión
        Schema::create('antecedentes_clinicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $table->foreignId('atencion_id')->nullable()->constrained('atenciones')->nullOnDelete();
            $table->foreignId('medico_id')->constrained('users');
            $table->text('app')->nullable();
            $table->text('apf')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antecedentes_clinicos');
        Schema::dropIfExists('consulta_procedimientos');
        Schema::dropIfExists('consulta_recetas');
        Schema::dropIfExists('consulta_estudios');
        Schema::dropIfExists('consulta_diagnosticos');
    }
};
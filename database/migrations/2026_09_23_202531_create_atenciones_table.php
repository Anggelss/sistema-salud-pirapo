<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Una "atención" es la visita del paciente. Situación (estado):
        //   A = pasó por Admisión | P = completó Preconsulta | C = culminó la Consulta | R = pendiente de re-evaluación
        Schema::create('atenciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $table->foreignId('turno_id')->nullable()->constrained('turnos')->nullOnDelete();
            $table->foreignId('medico_id')->nullable()->constrained('users')->nullOnDelete(); // profesional asignado
            $table->unsignedInteger('orden')->default(0);          // número de orden de admisión del día
            $table->string('servicio')->default('Medicina General');
            $table->string('tipo_atencion')->default('Externa');   // Externa, Teleconsulta, Urgencia, Extramural, Domiciliaria
            $table->string('motivo')->nullable();
            $table->string('rac')->nullable();                     // nivel de urgencia (solo Urgencia)
            $table->string('consultorio')->nullable();
            $table->string('esquema_vacunacion')->nullable();      // Sí / No
            $table->dateTime('llamado_at')->nullable();            // llamada activa en la sala de espera
            $table->boolean('reasignar_pendiente')->default(false); // se cambió el tipo de consulta: falta reasignar
            // ¿Viene referido?
            $table->boolean('viene_referido')->default(false);
            $table->string('referido_region')->nullable();
            $table->string('referido_distrito')->nullable();
            $table->string('referido_establecimiento')->nullable();
            // Acompañante (menores de edad)
            $table->string('tipo_acompanante')->nullable();
            $table->string('cedula_acompanante')->nullable();
            $table->string('nombre_acompanante')->nullable();
            $table->enum('estado', ['A', 'P', 'C', 'R'])->default('A');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atenciones');
    }
};
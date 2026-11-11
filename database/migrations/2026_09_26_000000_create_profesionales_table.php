<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Datos de atención de cada médico/profesional (el usuario es el que inicia sesión)
        Schema::create('profesionales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('numero_registro')->unique();
            $table->string('servicio');
            $table->string('consultorio')->nullable();
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->json('dias'); // días de atención: [1,2,3,4,5] (1 = lunes ... 7 = domingo)
            $table->json('tipos_atencion'); // ['Externa', 'Teleconsulta', ...]
            $table->boolean('guardia')->default(false); // atiende en el turno de Guardia (Urgencias)
            $table->timestamps();
        });

        // Permisos: mientras dura, el profesional no admite pacientes
        Schema::create('permisos_profesionales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profesional_id')->constrained('profesionales')->cascadeOnDelete();
            $table->dateTime('desde');
            $table->dateTime('hasta');
            $table->string('motivo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permisos_profesionales');
        Schema::dropIfExists('profesionales');
    }
};
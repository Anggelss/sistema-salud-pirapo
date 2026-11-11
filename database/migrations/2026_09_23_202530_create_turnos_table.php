<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $table->foreignId('medico_id')->constrained('users')->cascadeOnDelete(); // usuario con rol "medico"
            $table->date('fecha');
            $table->time('hora');
            $table->string('motivo')->nullable();
            $table->enum('estado', ['pendiente', 'admitido', 'cancelado'])->default('pendiente');
            $table->timestamps();

            $table->index(['medico_id', 'fecha', 'hora']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};

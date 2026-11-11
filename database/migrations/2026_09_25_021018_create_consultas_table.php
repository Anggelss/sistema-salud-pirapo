<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atencion_id')->unique()->constrained('atenciones')->cascadeOnDelete();
            $table->foreignId('medico_id')->constrained('users');
            $table->string('motivo_consulta')->nullable();
            $table->text('historia_actual')->nullable();
            $table->text('impresion_diagnostica')->nullable();
            $table->text('evolucion')->nullable();        // evolución / otros datos (examen físico)
            $table->decimal('hba1c', 4, 1)->nullable();
            $table->text('indicaciones')->nullable();     // indicaciones de la receta
            $table->string('destino_paciente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};
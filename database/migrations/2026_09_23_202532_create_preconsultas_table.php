<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preconsultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atencion_id')->unique()->constrained('atenciones')->cascadeOnDelete();
            $table->string('embarazada')->nullable();               // Sí / No (mujeres de 8 a 59 años)
            $table->date('fum')->nullable();                        // fecha de última menstruación
            $table->unsignedTinyInteger('semanas_gestacion')->nullable();
            $table->decimal('temperatura', 4, 1)->nullable();
            $table->string('presion_arterial', 10)->nullable();
            $table->unsignedSmallInteger('frecuencia_respiratoria')->nullable();
            $table->unsignedSmallInteger('pulso')->nullable();
            $table->unsignedTinyInteger('saturacion_oxigeno')->nullable();
            $table->decimal('peso', 5, 2)->nullable();
            $table->decimal('talla', 5, 1)->nullable();
            $table->decimal('circunferencia_abdominal', 5, 1)->nullable();
            $table->decimal('imc', 4, 1)->nullable();
            $table->string('motivo_consulta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preconsultas');
    }
};
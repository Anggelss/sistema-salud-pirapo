<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Catálogos para el autocompletado de la consulta
        foreach (['cie10', 'cie9', 'estudios'] as $nombre) {
            Schema::create($nombre, function (Blueprint $table) {
                $table->id();
                $table->string('codigo')->unique();
                $table->string('nombre');
            });
        }

        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->string('presentacion')->nullable();
            $table->string('concentracion')->nullable();
            $table->integer('stock')->default(100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
        Schema::dropIfExists('estudios');
        Schema::dropIfExists('cie9');
        Schema::dropIfExists('cie10');
    }
};
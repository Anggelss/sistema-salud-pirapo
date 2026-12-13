<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            $table->text('anamnesis')->nullable();
            $table->string('codigo_cie10', 30)->nullable();
            $table->string('nombre_diagnostico', 180)->nullable();
            $table->string('tipo_diagnostico', 40)->nullable();
            $table->text('observacion')->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            $table->dropColumn(['anamnesis', 'codigo_cie10', 'nombre_diagnostico', 'tipo_diagnostico', 'observacion']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profesionales', function (Blueprint $table) {
            // null = atiende los tipos comunes (Externa, Teleconsulta, Extramural, Domiciliaria)
            $table->json('tipos_atencion')->nullable();
            $table->boolean('guardia')->default(false);   // true = atiende en la Guardia (Urgencias)
        });
    }

    public function down(): void
    {
        Schema::table('profesionales', function (Blueprint $table) {
            $table->dropColumn(['tipos_atencion', 'guardia']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('accesos')->nullable();               // null = usa los accesos estándar de su rol
            $table->boolean('activo')->default(true);          // un usuario desactivado no puede ingresar
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['accesos', 'activo']);
        });
    }
};

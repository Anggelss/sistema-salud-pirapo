<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pacientes: nunca se eliminan; se dan de baja y conservan todo su historial
        Schema::table('pacientes', function (Blueprint $table) {
            $table->boolean('activo')->default(true);
            $table->dateTime('fecha_baja')->nullable();
            $table->string('motivo_baja')->nullable();
            $table->text('observacion_baja')->nullable();
            $table->foreignId('baja_por')->nullable()->constrained('users')->nullOnDelete();
        });

        // Atenciones: se pueden cancelar si el paciente no vino (estado X)
        Schema::table('atenciones', function (Blueprint $table) {
            $table->string('motivo_cancelacion')->nullable();
            $table->dateTime('cancelado_at')->nullable();
            $table->foreignId('cancelado_por')->nullable()->constrained('users')->nullOnDelete();
        });
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE atenciones MODIFY estado ENUM('A','P','C','R','X') NOT NULL DEFAULT 'A'");
        }

        // Los datos que ya estaban cargados pasan a MAYÚSCULAS (los nuevos se guardan así solos)
        $columnas = ['primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'apellido_casada', 'barrio',
            'direccion', 'numero_casa', 'referencia', 'sector', 'manzana', 'residencia_ocasional', 'ocupacion', 'profesion',
            'departamento', 'distrito', 'nacionalidad', 'pais_nacimiento', 'departamento_nacimiento', 'distrito_nacimiento'];
        foreach ($columnas as $columna) {
            if (Schema::hasColumn('pacientes', $columna)) {
                DB::table('pacientes')->whereNotNull($columna)->update([$columna => DB::raw("UPPER(`{$columna}`)")]);
            }
        }
        DB::table('users')->update(['name' => DB::raw('UPPER(`name`)')]);
        DB::table('turnos')->whereNotNull('motivo')->update(['motivo' => DB::raw('UPPER(`motivo`)')]);
    }

    public function down(): void
    {
        Schema::table('atenciones', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancelado_por');
            $table->dropColumn(['motivo_cancelacion', 'cancelado_at']);
        });
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('baja_por');
            $table->dropColumn(['activo', 'fecha_baja', 'motivo_baja', 'observacion_baja']);
        });
    }
};

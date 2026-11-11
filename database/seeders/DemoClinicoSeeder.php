<?php

namespace Database\Seeders;

use App\Models\Atencion;
use App\Models\HorarioProfesional;
use App\Models\Paciente;
use App\Models\PermisoProfesional;
use App\Models\Profesional;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba para ver Horarios, Preconsulta y Consulta funcionando.
 * Ejecutar con:  php artisan db:seed --class=DemoClinicoSeeder
 */
class DemoClinicoSeeder extends Seeder
{
    public function run(): void
    {
        $userMedico = User::where('cedula', '4567890')->value('id');

        $profesionales = [
            ['12345', 'Dr. Carlos Benítez',   'Clínica médica',            '1', $userMedico, 'Mañana', '07:00', '13:00'],
            ['23456', 'Dra. Laura Gómez',     'Pediatría',                 '2', null,        'Mañana', '07:00', '13:00'],
            ['34567', 'Lic. Ana Duarte',      'Consultorio PANI',          '3', null,        'Tarde',  '13:00', '19:00'],
            ['45678', 'Dr. Pablo Ruiz',       'Urgencias trauma general',  'G1', null,       'Guardia', '19:00', '07:00'],
            ['56789', 'Dra. Rosa Martínez',   'Urgencias IRA Adultos',     'G2', null,       'Guardia', '19:00', '07:00'],
            ['67890', 'Dr. Mario Cabrera',    'Ginecología',               '4', null,        'Mañana', '07:00', '13:00'],
        ];

        $creados = [];
        foreach ($profesionales as [$reg, $nombre, $servicio, $consultorio, $userId, $turno, $ini, $fin]) {
            $p = Profesional::updateOrCreate(
                ['registro_profesional' => $reg],
                ['nombre' => $nombre, 'servicio' => $servicio, 'nro_consultorio' => $consultorio, 'user_id' => $userId, 'activo' => true]
            );
            $p->horarios()->delete();
            for ($dia = 0; $dia <= 6; $dia++) {   // todos los días, para que la demo funcione cualquier día
                HorarioProfesional::create([
                    'profesional_id' => $p->id, 'dia_semana' => $dia, 'turno' => $turno,
                    'hora_inicio' => $ini, 'hora_fin' => $fin,
                ]);
            }
            $creados[$reg] = $p;
        }

        // El Dr. Cabrera tiene un permiso vigente hoy (se muestra el aviso en rojo)
        $creados['67890']->permisos()->delete();
        PermisoProfesional::create([
            'profesional_id' => $creados['67890']->id,
            'desde' => Carbon::today()->setTime(7, 0),
            'hasta' => Carbon::today()->setTime(13, 0),
            'motivo' => 'Capacitación',
        ]);

        // Pacientes de prueba
        $pacientes = [
            ['1000001', 'Ruth',   'Noelia', 'González', 'Duré',   '1993-01-04', 'F'],
            ['1000002', 'Juan',   null,     'Pereira',  'Acosta', '1980-06-15', 'M'],
            ['1000003', 'María',  null,     'Ortiz',    null,     '2018-03-22', 'F'],
            ['1000004', 'Pedro',  'Luis',   'Villalba', null,     '1965-11-30', 'M'],
        ];
        $pac = [];
        foreach ($pacientes as [$doc, $n1, $n2, $a1, $a2, $nac, $sexo]) {
            $pac[$doc] = Paciente::updateOrCreate(
                ['numero_documento' => $doc],
                [
                    'tipo_documento' => '1', 'primer_nombre' => $n1, 'segundo_nombre' => $n2,
                    'primer_apellido' => $a1, 'segundo_apellido' => $a2,
                    'fecha_nacimiento' => $nac, 'sexo' => $sexo, 'telefono' => '0981000000',
                ]
            );
        }

        // Atenciones de hoy (solo si el paciente no tiene una hoy)
        $atenciones = [
            ['1000001', '12345', 'Externa',  null,       null,                         'Control de rutina'],
            ['1000002', '12345', 'Externa',  null,       now()->addMinutes(5)->format('H:i') . ':00', 'Dolor de cabeza'],
            ['1000003', '23456', 'Externa',  null,       null,                         'Fiebre'],
            ['1000004', '56789', 'Urgencia', 'Amarillo', null,                         'Dificultad para respirar'],
        ];
        foreach ($atenciones as [$doc, $reg, $tipo, $rac, $hora, $motivo]) {
            $existe = Atencion::where('paciente_id', $pac[$doc]->id)->whereDate('created_at', Carbon::today())->exists();
            if (!$existe) {
                Atencion::create([
                    'paciente_id' => $pac[$doc]->id, 'profesional_id' => $creados[$reg]->id,
                    'servicio' => $creados[$reg]->servicio, 'tipo_atencion' => $tipo,
                    'estado' => 'A', 'nivel_urgencia' => $rac, 'hora_agendada' => $hora, 'motivo' => $motivo,
                ]);
            }
        }
    }
}

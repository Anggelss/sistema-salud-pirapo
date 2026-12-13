<?php

namespace Database\Seeders;

use App\Models\Atencion;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\PermisoProfesional;
use App\Models\Preconsulta;
use App\Models\Profesional;
use App\Models\Turno;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Usuarios (contraseña de todos: CentroSalud2025) ----
        $usuarios = [
            ['name' => 'Administrador',     'cedula' => '1234567', 'rol' => 'admin'],
            ['name' => 'Admisión',          'cedula' => '2345678', 'rol' => 'admision'],
            ['name' => 'Enfermería',        'cedula' => '3456789', 'rol' => 'enfermeria'],
            ['name' => 'Dra. Laura Gómez',  'cedula' => '4567890', 'rol' => 'medico'],
            ['name' => 'Dr. Carlos Benítez', 'cedula' => '5678901', 'rol' => 'medico'],
            ['name' => 'Dra. Sandra Ávalos', 'cedula' => '6789012', 'rol' => 'medico'],
            ['name' => 'Dr. Fredi Gómez',    'cedula' => '7890123', 'rol' => 'medico'],
            ['name' => 'Lic. Laura Duré',    'cedula' => '8901234', 'rol' => 'medico'],
            ['name' => 'Dr. Pablo Tsai',     'cedula' => '9012345', 'rol' => 'medico'],
        ];
        foreach ($usuarios as $u) {
            User::updateOrCreate(
                ['cedula' => $u['cedula']],
                ['name' => $u['name'], 'rol' => $u['rol'], 'password' => Hash::make('CentroSalud2025')]
            );
        }
        $medico = User::where('cedula', '4567890')->first();
        $carlos = User::where('cedula', '5678901')->first();

        // ---- Horario de profesionales (atienden todos los días para que la demo siempre muestre datos) ----
        $todos = [1, 2, 3, 4, 5, 6, 7];
        $fichas = [
            ['4567890', 'REG-4546', 'Clínica Médica',        '2',   '07:00', '14:00'],
            ['5678901', 'REG-1234', 'Pediatría',             '3',   '14:00', '19:00'],
            ['6789012', 'REG-0123', 'Clínica Médica',        '1',   '07:00', '12:00'],
            ['7890123', 'REG-3849', 'Medicina Familiar',     '10',  '07:00', '11:00'],
            ['8901234', 'REG-4807', 'Nutrición',             '107', '07:00', '13:00'],
            ['9012345', 'REG-2020', 'Clínica Médica',        'Guardia', '00:00', '23:59'],
        ];
        foreach ($fichas as [$cedula, $registro, $servicio, $consultorio, $inicio, $fin]) {
            $esGuardia = $cedula === '9012345'; // el Dr. Pablo Tsai atiende en la Guardia (Urgencias)
            Profesional::create([
                'guardia' => $esGuardia,
                'tipos_atencion' => $esGuardia ? ['Urgencia'] : ['Externa', 'Teleconsulta', 'Extramural', 'Domiciliaria'],
                'user_id' => User::where('cedula', $cedula)->value('id'),
                'numero_registro' => $registro, 'servicio' => $servicio, 'consultorio' => $consultorio,
                'hora_inicio' => $inicio, 'hora_fin' => $fin, 'dias' => $todos,
            ]);
        }

        // Un profesional de permiso hoy (se muestra el aviso en rojo en el horario)
        PermisoProfesional::create([
            'profesional_id' => Profesional::where('numero_registro', 'REG-3849')->value('id'),
            'desde' => today()->setTime(9, 45), 'hasta' => today()->setTime(23, 59), 'motivo' => 'Capacitación',
        ]);

        // ---- Pacientes de ejemplo ----
        $base = ['tipo_documento' => '1', 'nacionalidad' => 'PARAGUAYA', 'departamento' => 'ITAPÚA', 'distrito' => 'PIRAPÓ'];
        $ana    = Paciente::create($base + ['numero_documento' => '4123456', 'primer_nombre' => 'Ana',   'primer_apellido' => 'Benítez', 'segundo_apellido' => 'Rojas',  'fecha_nacimiento' => '1985-03-12', 'sexo' => 'F', 'telefono' => '0971 123 456', 'barrio' => 'Centro']);
        $juan   = Paciente::create($base + ['numero_documento' => '3987654', 'primer_nombre' => 'Juan',  'primer_apellido' => 'Pérez',   'segundo_apellido' => 'Díaz',   'fecha_nacimiento' => '1960-07-30', 'sexo' => 'M', 'telefono' => '0982 654 321', 'barrio' => 'San Blas']);
        $maria  = Paciente::create($base + ['numero_documento' => '5234567', 'primer_nombre' => 'María', 'primer_apellido' => 'López',   'segundo_apellido' => 'Ortiz',  'fecha_nacimiento' => '2019-11-02', 'sexo' => 'F', 'barrio' => 'Puerto']);
        $pedro  = Paciente::create($base + ['numero_documento' => '2876543', 'primer_nombre' => 'Pedro', 'primer_apellido' => 'Giménez', 'fecha_nacimiento' => '1995-01-20', 'sexo' => 'M']);

        // ---- Una atención en cada paso del flujo, para ver el sistema funcionando ----
        Atencion::create(['paciente_id' => $ana->id, 'medico_id' => $medico->id, 'motivo' => 'Dolor de cabeza y fiebre', 'estado' => 'A']);

        $a2 = Atencion::create(['paciente_id' => $juan->id, 'medico_id' => $medico->id, 'motivo' => 'Control de presión', 'estado' => 'P']);
        Preconsulta::create(['atencion_id' => $a2->id, 'temperatura' => 36.6, 'presion_arterial' => '150/95', 'peso' => 82, 'talla' => 170, 'saturacion_oxigeno' => 97, 'motivo_consulta' => 'Control de presión arterial']);

        $a3 = Atencion::create(['paciente_id' => $maria->id, 'medico_id' => $carlos->id, 'servicio' => 'Pediatría', 'motivo' => 'Tos', 'estado' => 'C']);
        Preconsulta::create(['atencion_id' => $a3->id, 'temperatura' => 37.8, 'peso' => 15.5, 'talla' => 98, 'saturacion_oxigeno' => 96, 'motivo_consulta' => 'Tos y congestión nasal']);
        Consulta::create(['atencion_id' => $a3->id, 'medico_id' => $carlos->id, 'anamnesis' => 'Tos de 3 días, sin dificultad respiratoria.',
            'codigo_cie10' => 'J06.9 - Infección aguda de vías respiratorias superiores', 'tipo_diagnostico' => 'confirmado_nuevo',
            'indicaciones' => 'Abundante líquido, paracetamol si hay fiebre. Control en 3 días.', 'destino_paciente' => 'Alta']);

        // ---- Un turno para hoy ----
        Turno::create(['paciente_id' => $pedro->id, 'medico_id' => $medico->id, 'fecha' => today(), 'hora' => '15:30', 'motivo' => 'Consulta general']);
    }
}

<?php

/*
|--------------------------------------------------------------------------
| ACCESOS DEL SISTEMA
|--------------------------------------------------------------------------
| 'permisos'     : todo lo que el administrador puede activar o desactivar con los interruptores.
| 'por_rol'      : accesos estándar de cada rol (se usan mientras el usuario no tenga accesos personalizados).
| 'dependencias' : si se activa una cosa, también hace falta la otra (se activan juntas).
| El administrador siempre tiene acceso total. Usuarios y Profesionales son solo del administrador.
*/
return [

    'permisos' => [
        'pacientes.ver'      => ['grupo' => 'Pacientes', 'nombre' => 'Ver pacientes y su ficha', 'detalle' => 'Lista de pacientes y sus datos personales.'],
        'pacientes.editar'   => ['grupo' => 'Pacientes', 'nombre' => 'Registrar y editar pacientes', 'detalle' => 'Crear pacientes nuevos y corregir sus datos.'],
        'pacientes.eliminar' => ['grupo' => 'Pacientes', 'nombre' => 'Dar de baja pacientes', 'detalle' => 'Marca al paciente como dado de baja y puede reactivarlo. Su historial nunca se borra.'],

        'turnos.ver'         => ['grupo' => 'Turnos y horarios', 'nombre' => 'Ver turnos', 'detalle' => 'Lista de turnos agendados (el médico ve solo los suyos).'],
        'turnos.gestionar'   => ['grupo' => 'Turnos y horarios', 'nombre' => 'Dar y cancelar turnos', 'detalle' => 'Agendar turnos con horarios libres y cancelarlos.'],
        'horarios.ver'       => ['grupo' => 'Turnos y horarios', 'nombre' => 'Ver horario de profesionales', 'detalle' => 'Quién atiende hoy, consultorio, permisos y pacientes.'],

        'admision.usar'      => ['grupo' => 'Atención al paciente', 'nombre' => '1. Admisión', 'detalle' => 'Buscar al paciente y registrar su llegada.'],
        'preconsulta.usar'   => ['grupo' => 'Atención al paciente', 'nombre' => '2. Preconsulta', 'detalle' => 'Tomar signos vitales.'],
        'consulta.usar'      => ['grupo' => 'Atención al paciente', 'nombre' => '3. Consulta médica', 'detalle' => 'Atender al paciente y registrar el diagnóstico.'],

        'historial.ver'      => ['grupo' => 'Historia clínica y reportes', 'nombre' => 'Ver historia clínica', 'detalle' => 'Diagnósticos y consultas anteriores del paciente.'],
        'reportes.ver'       => ['grupo' => 'Historia clínica y reportes', 'nombre' => 'Ver reportes', 'detalle' => 'Reporte de producción por fechas.'],
    ],

    'por_rol' => [
        'admision'   => ['pacientes.ver', 'pacientes.editar', 'turnos.ver', 'turnos.gestionar', 'horarios.ver', 'admision.usar'],
        'enfermeria' => ['pacientes.ver', 'horarios.ver', 'preconsulta.usar', 'historial.ver'],
        'medico'     => ['pacientes.ver', 'turnos.ver', 'horarios.ver', 'consulta.usar', 'historial.ver', 'reportes.ver'],
        'otro'       => ['pacientes.ver', 'horarios.ver'],
    ],

    'dependencias' => [
        'pacientes.editar'   => ['pacientes.ver'],
        'pacientes.eliminar' => ['pacientes.ver'],
        'turnos.gestionar'   => ['turnos.ver'],
    ],
];

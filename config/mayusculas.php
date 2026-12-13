<?php

/*
| Campos de texto que el sistema guarda SIEMPRE en MAYÚSCULAS (sin importar cómo se escriban).
| Solo texto libre: los campos con valores fijos (sexo, tipo de atención, listas desplegables) y el
| correo electrónico no se tocan. Para agregar un campo, escriba aquí su nombre.
*/
return [
    'campos' => [
        // Personas
        'primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'apellido_casada',
        'nombre_acompanante', 'cedula_acompanante', 'name',
        // Documento, domicilio y datos sociales
        'numero_documento', 'distrito', 'distrito_nacimiento', 'barrio', 'direccion', 'numero_casa', 'referencia',
        'sector', 'manzana', 'residencia_ocasional', 'ocupacion', 'profesion',
        'referido_distrito', 'referido_establecimiento',
        // Profesionales
        'consultorio', 'numero_registro',
        // Turnos, preconsulta y consulta
        'motivo', 'motivo_consulta', 'anamnesis', 'historia_actual', 'impresion_diagnostica', 'evolucion',
        'observacion', 'indicaciones', 'nombre_diagnostico', 'codigo_cie10',
        // Bajas y cancelaciones
        'observacion_baja',
    ],
];

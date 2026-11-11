<?php
 
return [
    // Datos del establecimiento. El código se usa para armar los códigos provisorios de pacientes.
    'establecimiento' => [
        'codigo' => env('HIS_CODIGO', '1824'),
        'nombre' => env('HIS_NOMBRE', 'Centro de Salud Pirapó Puerto'),
    ],
];
 
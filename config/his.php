<?php

/*
| Datos y listas que usa el módulo de Admisión (según el Manual de Usuario HIS Ambulatoria).
| Para cambiar una lista (ej. seguros médicos) basta con editarla aquí.
*/
return [

    'establecimiento' => [
        // El código se usa para armar los códigos provisorios de pacientes sin documento.
        'codigo' => env('HIS_CODIGO', '1824'),
        'nombre' => env('HIS_NOMBRE', 'Centro de Salud Pirapó Puerto'),
    ],

    'estado_conyugal' => ['Soltero/a', 'Casado/a', 'Unión de hecho', 'Divorciado/a', 'Viudo/a', 'Separado/a', 'Menor'],

    // "Apellido de casada" solo se pide a mujeres con alguno de estos estados conyugales
    'estados_con_apellido_casada' => ['Casado/a', 'Divorciado/a', 'Viudo/a', 'Separado/a'],

    'pueblos_indigenas' => [
        'Aché', 'Angaité', 'Avá Guaraní', 'Ayoreo', 'Enlhet Norte', 'Enxet Sur', 'Guaná', 'Guaraní Ñandéva',
        'Guaraní Occidental', 'Maká', 'Manjui', 'Mbya Guaraní', 'Nivaclé', 'Paĩ Tavyterã', 'Qom',
        'Sanapaná', 'Toba Maskoy', 'Tomáraho', 'Yvytoso',
    ],

    'nivel_educativo' => ['Sin instrucción', 'Primaria incompleta', 'Primaria completa', 'Secundaria incompleta', 'Secundaria completa',
        'Técnico', 'Universitario incompleto', 'Universitario completo', 'Posgrado'],

    'seguros' => ['Ninguno', 'IPS', 'Sanidad Militar', 'Sanidad Policial', 'Seguro privado', 'Otro'],

    'situacion_laboral' => ['Empleado/a', 'Independiente', 'Desempleado/a', 'Jubilado/a o pensionado/a', 'Estudiante', 'Ama de casa', 'Otra'],

    'tipos_acompanante' => ['Madre', 'Padre', 'Tutor/a', 'Abuelo/a', 'Hermano/a', 'Tío/a', 'Otro familiar', 'Otra persona'],

    'departamentos' => [
        'CONCEPCIÓN', 'SAN PEDRO', 'CORDILLERA', 'GUAIRÁ', 'CAAGUAZÚ', 'CAAZAPÁ', 'ITAPÚA', 'MISIONES', 'PARAGUARÍ',
        'ALTO PARANÁ', 'CENTRAL', 'ÑEEMBUCÚ', 'AMAMBAY', 'CANINDEYÚ', 'PRESIDENTE HAYES', 'BOQUERÓN', 'ALTO PARAGUAY', 'CAPITAL',
    ],

    // Distritos de cada departamento. El distrito escrito en Admisión debe estar en esta lista
    // (si falta alguno, agréguelo aquí). Se comparan sin importar tildes ni mayúsculas.
    'distritos' => [
        'CONCEPCIÓN' => ['CONCEPCIÓN', 'AZOTEY', 'ARROYITO', 'BELÉN', 'HORQUETA', 'LORETO', 'PASO BARRETO', 'SAN ALFREDO',
            'SAN CARLOS DEL APA', 'SAN LÁZARO', 'SARGENTO JOSÉ FÉLIX LÓPEZ', 'YBY YAÚ'],
        'SAN PEDRO' => ['SAN PEDRO DEL YCUAMANDIYÚ', 'ANTEQUERA', 'CAPIIBARY', 'CHORÉ', 'GENERAL ELIZARDO AQUINO',
            'GENERAL ISIDORO RESQUÍN', 'GUAYAIBÍ', 'ITACURUBÍ DEL ROSARIO', 'LIBERACIÓN', 'LIMA', 'NUEVA GERMANIA',
            'SAN ESTANISLAO', 'SAN PABLO', 'SAN VICENTE PANCHOLO', 'SANTA ROSA DEL AGUARAY', 'TACUATÍ', 'UNIÓN',
            'VEINTICINCO DE DICIEMBRE', 'VILLA DEL ROSARIO', 'YATAITY DEL NORTE', 'YRYBUCUÁ'],
        'CORDILLERA' => ['CAACUPÉ', 'ALTOS', 'ARROYOS Y ESTEROS', 'ATYRÁ', 'CARAGUATAY', 'EMBOSCADA', 'EUSEBIO AYALA',
            'ISLA PUCÚ', 'ITACURUBÍ DE LA CORDILLERA', 'JUAN DE MENA', 'LOMA GRANDE', 'MBOCAYATY DEL YHAGUY',
            'NUEVA COLOMBIA', 'PIRIBEBUY', 'PRIMERO DE MARZO', 'SAN BERNARDINO', 'SAN JOSÉ OBRERO', 'SANTA ELENA',
            'TOBATÍ', 'VALENZUELA'],
        'GUAIRÁ' => ['VILLARRICA', 'BORJA', 'CAPITÁN MAURICIO JOSÉ TROCHE', 'CORONEL MARTÍNEZ', 'DOCTOR BOTRELL',
            'FÉLIX PÉREZ CARDOZO', 'GARAY', 'INDEPENDENCIA', 'ITAPÉ', 'ITURBE', 'JOSÉ FASSARDI', 'MBOCAYATY',
            'NATALICIO TALAVERA', 'ÑUMÍ', 'PASO YOBÁI', 'SAN SALVADOR', 'TEBICUARY', 'YATAITY'],
        'CAAGUAZÚ' => ['CORONEL OVIEDO', 'CAAGUAZÚ', 'CARAYAÓ', 'DR. CECILIO BÁEZ', 'DR. J. EULOGIO ESTIGARRIBIA',
            'DR. JUAN MANUEL FRUTOS', 'JOSÉ DOMINGO OCAMPOS', 'LA PASTORA', 'MARISCAL FRANCISCO SOLANO LÓPEZ',
            'NUEVA LONDRES', 'NUEVA TOLEDO', 'R.I. 3 CORRALES', 'RAÚL ARSENIO OVIEDO', 'REPATRIACIÓN', 'SAN JOAQUÍN',
            'SAN JOSÉ DE LOS ARROYOS', 'SANTA ROSA DEL MBUTUY', 'SIMÓN BOLÍVAR', 'TEMBIAPORÁ', 'TRES DE FEBRERO',
            'VAQUERÍA', 'YHÚ'],
        'CAAZAPÁ' => ['CAAZAPÁ', 'ABAÍ', 'BUENA VISTA', 'DR. MOISÉS SANTIAGO BERTONI', 'FULGENCIO YEGROS',
            'GENERAL HIGINIO MORÍNIGO', 'MACIEL', 'SAN JUAN NEPOMUCENO', 'TAVAÍ', 'TRES DE MAYO', 'YEGROS', 'YUTY'],
        'ITAPÚA' => ['ALTO VERÁ', 'BELLA VISTA', 'CAMBYRETÁ', 'CAPITÁN MEZA', 'CAPITÁN MIRANDA', 'CARLOS ANTONIO LÓPEZ',
            'CARMEN DEL PARANÁ', 'CORONEL BOGADO', 'EDELIRA', 'ENCARNACIÓN', 'FRAM', 'GENERAL ARTIGAS', 'GENERAL DELGADO',
            'HOHENAU', 'ITAPÚA POTY', 'JESÚS', 'JOSÉ LEANDRO OVIEDO', 'LA PAZ', 'MAYOR OTAÑO', 'NATALIO', 'NUEVA ALBORADA',
            'OBLIGADO', 'PIRAPÓ', 'SAN COSME Y DAMIÁN', 'SAN JUAN DEL PARANÁ', 'SAN PEDRO DEL PARANÁ', 'SAN RAFAEL DEL PARANÁ',
            'TOMÁS ROMERO PEREIRA', 'TRINIDAD', 'YATYTAY'],
        'MISIONES' => ['SAN JUAN BAUTISTA', 'AYOLAS', 'SAN IGNACIO', 'SAN MIGUEL', 'SAN PATRICIO', 'SANTA MARÍA',
            'SANTA ROSA', 'SANTIAGO', 'VILLA FLORIDA', 'YABEBYRY'],
        'PARAGUARÍ' => ['PARAGUARÍ', 'ACAHAY', 'CAAPUCÚ', 'CARAPEGUÁ', 'ESCOBAR', 'GENERAL BERNARDINO CABALLERO',
            'LA COLMENA', 'MBUYAPEY', 'PIRAYÚ', 'QUIINDY', 'QUYQUYHÓ', 'ROQUE GONZÁLEZ DE SANTA CRUZ', 'SAPUCAI',
            'TEBICUARYMÍ', 'YAGUARÓN', 'YBYCUÍ', 'YBYTYMÍ'],
        'ALTO PARANÁ' => ['CIUDAD DEL ESTE', 'PRESIDENTE FRANCO', 'DOMINGO MARTÍNEZ DE IRALA', 'DR. JUAN LEÓN MALLORQUÍN',
            'HERNANDARIAS', 'ITAKYRY', 'JUAN E. O\'LEARY', 'ÑACUNDAY', 'YGUAZÚ', 'LOS CEDRALES', 'MINGA GUAZÚ', 'SAN CRISTÓBAL',
            'SANTA RITA', 'NARANJAL', 'SANTA ROSA DEL MONDAY', 'MINGA PORÁ', 'MBARACAYÚ', 'SAN ALBERTO', 'IRUÑA', 'TAVAPY',
            'DR. RAÚL PEÑA', 'SANTA FE DEL PARANÁ'],
        'CENTRAL' => ['AREGUÁ', 'CAPIATÁ', 'FERNANDO DE LA MORA', 'GUARAMBARÉ', 'ITÁ', 'ITAUGUÁ', 'J. AUGUSTO SALDÍVAR', 'LAMBARÉ',
            'LIMPIO', 'LUQUE', 'MARIANO ROQUE ALONSO', 'NUEVA ITALIA', 'ÑEMBY', 'SAN ANTONIO', 'SAN LORENZO', 'VILLA ELISA',
            'VILLETA', 'YPACARAÍ', 'YPANÉ'],
        'ÑEEMBUCÚ' => ['PILAR', 'ALBERDI', 'CERRITO', 'DESMOCHADOS', 'GENERAL JOSÉ EDUVIGIS DÍAZ', 'GUAZÚ CUÁ', 'HUMAITÁ',
            'ISLA UMBÚ', 'LAURELES', 'MAYOR JOSÉ J. MARTÍNEZ', 'PASO DE PATRIA', 'SAN JUAN BAUTISTA DEL ÑEEMBUCÚ',
            'TACUARAS', 'VILLA FRANCA', 'VILLA OLIVA', 'VILLALBÍN'],
        'AMAMBAY' => ['PEDRO JUAN CABALLERO', 'BELLA VISTA NORTE', 'CAPITÁN BADO', 'KARAPAÍ', 'ZANJA PYTÃ'],
        'CANINDEYÚ' => ['SALTO DEL GUAIRÁ', 'CORPUS CHRISTI', 'CURUGUATY', 'GENERAL FRANCISCO CABALLERO ÁLVAREZ', 'ITANARÁ',
            'KATUETÉ', 'LA PALOMA', 'MARACANÁ', 'NUEVA ESPERANZA', 'PUERTO ADELA', 'VILLA YGATIMÍ', 'YASY CAÑY',
            'YBY PYTÃ', 'YBYRAROBANÁ', 'YPE JHÚ'],
        'PRESIDENTE HAYES' => ['VILLA HAYES', 'BENJAMÍN ACEVAL', 'GENERAL JOSÉ MARÍA BRUGUEZ', 'JOSÉ FALCÓN', 'NANAWA',
            'PUERTO PINASCO', 'TENIENTE ESTEBAN MARTÍNEZ', 'TENIENTE 1° MANUEL IRALA FERNÁNDEZ'],
        'BOQUERÓN' => ['FILADELFIA', 'LOMA PLATA', 'MARISCAL ESTIGARRIBIA'],
        'ALTO PARAGUAY' => ['FUERTE OLIMPO', 'BAHÍA NEGRA', 'CARMELO PERALTA', 'PUERTO CASADO'],
        'CAPITAL' => ['ASUNCIÓN'],
    ],

    // País => nacionalidad (se completa sola al elegir el país de nacimiento)
    'paises' => [
        'PARAGUAY' => 'PARAGUAYA', 'ARGENTINA' => 'ARGENTINA', 'BRASIL' => 'BRASILEÑA', 'URUGUAY' => 'URUGUAYA',
        'BOLIVIA' => 'BOLIVIANA', 'CHILE' => 'CHILENA', 'PERÚ' => 'PERUANA', 'COLOMBIA' => 'COLOMBIANA',
        'VENEZUELA' => 'VENEZOLANA', 'ECUADOR' => 'ECUATORIANA', 'MÉXICO' => 'MEXICANA', 'CUBA' => 'CUBANA',
        'HAITÍ' => 'HAITIANA', 'REPÚBLICA DOMINICANA' => 'DOMINICANA', 'PANAMÁ' => 'PANAMEÑA', 'COSTA RICA' => 'COSTARRICENSE',
        'GUATEMALA' => 'GUATEMALTECA', 'ESTADOS UNIDOS' => 'ESTADOUNIDENSE', 'CANADÁ' => 'CANADIENSE', 'ESPAÑA' => 'ESPAÑOLA',
        'PORTUGAL' => 'PORTUGUESA', 'ITALIA' => 'ITALIANA', 'FRANCIA' => 'FRANCESA', 'ALEMANIA' => 'ALEMANA',
        'REINO UNIDO' => 'BRITÁNICA', 'PAÍSES BAJOS' => 'NEERLANDESA', 'SUIZA' => 'SUIZA', 'AUSTRIA' => 'AUSTRIACA',
        'POLONIA' => 'POLACA', 'UCRANIA' => 'UCRANIANA', 'RUSIA' => 'RUSA', 'JAPÓN' => 'JAPONESA', 'CHINA' => 'CHINA',
        'TAIWÁN' => 'TAIWANESA', 'COREA DEL SUR' => 'SURCOREANA', 'INDIA' => 'INDIA', 'LÍBANO' => 'LIBANESA',
        'SIRIA' => 'SIRIA', 'ISRAEL' => 'ISRAELÍ', 'SUDÁFRICA' => 'SUDAFRICANA', 'AUSTRALIA' => 'AUSTRALIANA',
    ],
];

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo CIE-10 de ejemplo (diagnósticos frecuentes en atención primaria).
 * Para producción cargue el catálogo oficial completo en la tabla `cie10` (codigo, nombre).
 */
class Cie10Seeder extends Seeder
{
    public function run(): void
    {
        $codigos = [
            'A09'   => 'Diarrea y gastroenteritis de presunto origen infeccioso',
            'A90'   => 'Fiebre del dengue [dengue clásico]',
            'A91'   => 'Fiebre del dengue hemorrágico',
            'B24'   => 'Enfermedad por virus de la inmunodeficiencia humana [VIH], sin otra especificación',
            'B34.9' => 'Infección viral, no especificada',
            'B35.9' => 'Dermatofitosis, no especificada',
            'B82.9' => 'Parasitosis intestinal, sin otra especificación',
            'B85.0' => 'Pediculosis debida a Pediculus humanus capitis',
            'B86'   => 'Escabiosis',
            'D50.9' => 'Anemia por deficiencia de hierro sin otra especificación',
            'E10.9' => 'Diabetes mellitus insulinodependiente sin mención de complicación',
            'E11.9' => 'Diabetes mellitus no insulinodependiente sin mención de complicación',
            'E44.0' => 'Desnutrición proteicocalórica moderada',
            'E66.9' => 'Obesidad, no especificada',
            'E78.5' => 'Hiperlipidemia, no especificada',
            'F32.9' => 'Episodio depresivo, no especificado',
            'F41.9' => 'Trastorno de ansiedad, no especificado',
            'G43.9' => 'Migraña, sin otra especificación',
            'H10.9' => 'Conjuntivitis, no especificada',
            'H66.9' => 'Otitis media, no especificada',
            'I10'   => 'Hipertensión esencial (primaria)',
            'I50.9' => 'Insuficiencia cardíaca, no especificada',
            'J00'   => 'Rinofaringitis aguda [resfriado común]',
            'J02.9' => 'Faringitis aguda, no especificada',
            'J03.9' => 'Amigdalitis aguda, no especificada',
            'J06.9' => 'Infección aguda de las vías respiratorias superiores, no especificada',
            'J18.9' => 'Neumonía, no especificada',
            'J20.9' => 'Bronquitis aguda, no especificada',
            'J45.9' => 'Asma, no especificada',
            'K21.9' => 'Enfermedad del reflujo gastroesofágico sin esofagitis',
            'K29.7' => 'Gastritis, no especificada',
            'K52.9' => 'Gastroenteritis y colitis no infecciosas, sin otra especificación',
            'K59.0' => 'Estreñimiento',
            'L08.9' => 'Infección local de la piel y del tejido subcutáneo, no especificada',
            'L20.9' => 'Dermatitis atópica, no especificada',
            'L30.9' => 'Dermatitis, no especificada',
            'M54.5' => 'Lumbago no especificado',
            'M79.1' => 'Mialgia',
            'N39.0' => 'Infección de vías urinarias, sitio no especificado',
            'N76.0' => 'Vaginitis aguda',
            'N92.6' => 'Menstruación irregular, no especificada',
            'R05'   => 'Tos',
            'R10.4' => 'Otros dolores abdominales y los no especificados',
            'R11'   => 'Náusea y vómito',
            'R50.9' => 'Fiebre, no especificada',
            'R51'   => 'Cefalea',
            'S01.9' => 'Herida de la cabeza, parte no especificada',
            'T14.9' => 'Traumatismo, no especificado',
            'Z00.0' => 'Examen médico general',
            'Z00.1' => 'Control de salud de rutina del niño',
            'Z23'   => 'Necesidad de inmunización contra una sola enfermedad bacteriana',
            'Z30.9' => 'Atención para la anticoncepción, no especificada',
            'Z34.9' => 'Supervisión de embarazo normal, no especificado',
            'Z76.0' => 'Emisión de prescripción repetida',
        ];

        foreach ($codigos as $codigo => $nombre) {
            DB::table('cie10')->updateOrInsert(['codigo' => $codigo], ['nombre' => $nombre]);
        }
    }
}

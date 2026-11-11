<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    public const TIPOS_DIAGNOSTICO = [
        'presuntivo' => 'Presuntivo',
        'confirmado_nuevo' => 'Confirmado nuevo',
        'confirmado_repetido' => 'Confirmado repetido',
    ];

    public const DESTINOS = [
        'Alta' => 'Alta médica',
        'Observacion' => 'Observación / Urgencias',
        'Referido' => 'Referido a otro centro',
        'Cita_Control' => 'Cita de control',
    ];

    protected $fillable = [
        'atencion_id', 'medico_id', 'anamnesis', 'codigo_cie10',
        'tipo_diagnostico', 'observacion', 'indicaciones', 'destino_paciente',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }
}

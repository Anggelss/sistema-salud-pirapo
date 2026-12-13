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
        'atencion_id', 'medico_id', 'anamnesis', 'historia_actual', 'impresion_diagnostica',
        'evolucion', 'codigo_cie10', 'nombre_diagnostico', 'tipo_diagnostico',
        'motivo_consulta', 'observacion', 'indicaciones', 'destino_paciente', 'hba1c',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class);
    }

    public function diagnosticos()
    {
        return $this->hasMany(ConsultaDiagnostico::class);
    }

    public function estudios()
    {
        return $this->hasMany(ConsultaEstudio::class);
    }

    public function recetas()
    {
        return $this->hasMany(ConsultaReceta::class);
    }

    public function procedimientos()
    {
        return $this->hasMany(ConsultaProcedimiento::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }
}

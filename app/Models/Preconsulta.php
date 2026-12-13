<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preconsulta extends Model
{
    protected $casts = ['fum' => 'date'];
    protected $fillable = [
        'atencion_id', 'temperatura', 'presion_arterial', 'peso',
        'talla', 'saturacion_oxigeno', 'motivo_consulta', 'embarazada', 'fum',
        'semanas_gestacion', 'frecuencia_respiratoria', 'pulso',
        'circunferencia_abdominal', 'imc',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class);
    }

    /** Índice de masa corporal, si hay peso y talla. */
    public function getImcAttribute(): ?float
    {
        if (!$this->peso || !$this->talla) {
            return null;
        }
        return round($this->peso / (($this->talla / 100) ** 2), 1);
    }
}

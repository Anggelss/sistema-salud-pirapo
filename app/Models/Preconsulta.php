<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preconsulta extends Model
{
    protected $fillable = [
        'atencion_id', 'temperatura', 'presion_arterial', 'peso',
        'talla', 'saturacion_oxigeno', 'motivo_consulta',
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

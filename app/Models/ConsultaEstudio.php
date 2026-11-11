<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultaEstudio extends Model
{
    protected $table = 'consulta_estudios';

    protected $fillable = ['consulta_id', 'codigo', 'nombre', 'nota'];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }
}

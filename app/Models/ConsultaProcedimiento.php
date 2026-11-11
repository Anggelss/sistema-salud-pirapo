<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultaProcedimiento extends Model
{
    protected $table = 'consulta_procedimientos';

    protected $fillable = ['consulta_id', 'codigo', 'nombre', 'estado', 'nota'];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }
}

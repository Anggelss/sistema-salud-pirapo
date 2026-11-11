<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultaReceta extends Model
{
    protected $table = 'consulta_recetas';

    protected $fillable = ['consulta_id', 'codigo', 'producto', 'via', 'dosis', 'cada_horas', 'durante_dias', 'cantidad'];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }
}

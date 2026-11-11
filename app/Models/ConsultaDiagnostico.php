<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultaDiagnostico extends Model
{
    protected $table = 'consulta_diagnosticos';

    protected $fillable = ['consulta_id', 'codigo', 'nombre', 'es_nuevo'];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }
}

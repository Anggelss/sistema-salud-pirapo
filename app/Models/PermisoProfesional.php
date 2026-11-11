<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermisoProfesional extends Model
{
    protected $table = 'permisos_profesionales';

    protected $fillable = ['profesional_id', 'desde', 'hasta', 'motivo'];
    protected $casts = ['desde' => 'datetime', 'hasta' => 'datetime'];

    public function profesional()
    {
        return $this->belongsTo(Profesional::class);
    }

    /** Texto del aviso, igual al del manual. */
    public function getMensajeAttribute(): string
    {
        return 'El profesional se encuentra de permiso desde ' . $this->desde->format('Y-m-d H:i')
             . ' hasta ' . $this->hasta->format('Y-m-d H:i') . '.';
    }
}

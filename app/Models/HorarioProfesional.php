<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioProfesional extends Model
{
    protected $table = 'horarios_profesionales';

    public const TURNOS = ['Mañana', 'Tarde', 'Noche', 'Guardia'];

    protected $fillable = ['profesional_id', 'dia_semana', 'turno', 'hora_inicio', 'hora_fin'];

    public function profesional()
    {
        return $this->belongsTo(Profesional::class, 'profesional_id');
    }

    public function getRangoAttribute(): string
    {
        return substr($this->hora_inicio, 0, 5) . ' - ' . substr($this->hora_fin, 0, 5);
    }
}

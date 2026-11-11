<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    protected $table = 'atenciones';

    public const SERVICIOS = Profesional::SERVICIOS; // misma lista que en Horario de Profesionales
    public const TIPOS = ['Externa', 'Urgencia'];

    // Pasos del flujo
    public const ESTADOS = [
        'A' => 'En espera de preconsulta',
        'P' => 'En espera de consulta',
        'C' => 'Atendido',
    ];

    protected $fillable = ['paciente_id', 'turno_id', 'medico_id', 'servicio', 'tipo_atencion', 'motivo', 'estado'];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function preconsulta()
    {
        return $this->hasOne(Preconsulta::class);
    }

    public function consulta()
    {
        return $this->hasOne(Consulta::class);
    }

    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'A' => 'warning',
            'P' => 'info',
            'C' => 'success',
            default => 'secondary',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    protected $table = 'atenciones';

    public const SERVICIOS = Profesional::SERVICIOS; // misma lista que en Horario de Profesionales
    public const TIPOS = ['Externa', 'Teleconsulta', 'Urgencia', 'Extramural', 'Domiciliaria'];

    // Pasos del flujo
    public const ESTADOS = [
        'A' => 'En espera de preconsulta',
        'P' => 'En espera de consulta',
        'C' => 'Atendido',
        'X' => 'Cancelada (no vino)',
    ];

    public const MOTIVOS_CANCELACION = [
        'NO SE PRESENTÓ',
        'SE RETIRÓ ANTES DE SER ATENDIDO',
        'CANCELADO POR EL PACIENTE',
        'ERROR DE ADMISIÓN',
    ];

    protected $fillable = [
        'paciente_id', 'turno_id', 'medico_id', 'servicio', 'tipo_atencion', 'motivo', 'estado',
        'orden', 'viene_referido', 'referido_region', 'referido_distrito', 'referido_establecimiento',
        'tipo_acompanante', 'cedula_acompanante', 'nombre_acompanante',
        'motivo_cancelacion', 'cancelado_at', 'cancelado_por',
    ];

    protected $casts = ['viene_referido' => 'boolean', 'cancelado_at' => 'datetime'];

    /** Número de orden de admisión: 1, 2, 3… y vuelve a empezar cada día. */
    public static function siguienteOrden(): int
    {
        return (int) static::whereDate('created_at', today())->max('orden') + 1;
    }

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
            'X' => 'dark',
            default => 'secondary',
        };
    }
}

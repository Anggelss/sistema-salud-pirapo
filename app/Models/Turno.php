<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    // Horarios de atención: cada 30 minutos, de 07:00 a 17:00
    public const HORARIOS = [
        '07:00', '07:30', '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30',
    ];

    protected $fillable = ['paciente_id', 'medico_id', 'fecha', 'hora', 'motivo', 'estado'];
    protected $casts = ['fecha' => 'date'];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => 'warning',
            'admitido' => 'success',
            default => 'secondary',
        };
    }

    /** Horarios libres de un médico en una fecha (formato "H:i"). */
    public static function horariosLibres(int $medicoId, string $fecha): array
    {
        $ocupados = static::where('medico_id', $medicoId)
            ->whereDate('fecha', $fecha)
            ->where('estado', '!=', 'cancelado')
            ->pluck('hora')
            ->map(fn ($h) => substr($h, 0, 5))
            ->all();

        $libres = array_values(array_diff(self::HORARIOS, $ocupados));

        // Si es hoy, no ofrecer horas que ya pasaron
        if ($fecha === today()->toDateString()) {
            $ahora = now()->format('H:i');
            $libres = array_values(array_filter($libres, fn ($h) => $h > $ahora));
        }

        return $libres;
    }
}

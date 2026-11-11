<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    protected $table = 'profesionales';

    public const SERVICIOS = [
        'Adultos Mayores', 'Alergia e Inmunología', 'Cardiología', 'Cirugía General', 'Clínica Médica',
        'Dermatología', 'Enfermería', 'Fisioterapia', 'Ginecología', 'Medicina Familiar',
        'Medicina General', 'Nutrición', 'Odontología', 'Pediatría', 'Traumatología',
    ];

    public const DIAS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];

    protected $fillable = ['user_id', 'numero_registro', 'servicio', 'consultorio', 'hora_inicio', 'hora_fin', 'dias'];
    protected $casts = ['dias' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function permisos()
    {
        return $this->hasMany(PermisoProfesional::class);
    }

    /** ¿Hoy es uno de sus días de atención? */
    public function atiendeHoy(): bool
    {
        return in_array(today()->dayOfWeekIso, array_map('intval', $this->dias ?? []), true);
    }

    /** Turno según la hora de inicio: antes de las 12:00 es mañana. */
    public function getTurnoAttribute(): string
    {
        return substr($this->hora_inicio, 0, 5) < '12:00' ? 'Mañana' : 'Tarde';
    }

    /** Permiso que está vigente en este momento (bloquea admisiones). */
    public function permisoActual(): ?PermisoProfesional
    {
        return $this->permisos()->where('desde', '<=', now())->where('hasta', '>=', now())->first();
    }

    /** Permiso que afecta lo que queda del día de hoy (para mostrar el aviso en rojo). */
    public function getPermisoHoyAttribute(): ?PermisoProfesional
    {
        return $this->permisos->first(fn ($p) => $p->hasta->gte(now()) && $p->desde->lte(now()->endOfDay()));
    }

    public function getDiasTextoAttribute(): string
    {
        return collect($this->dias ?? [])->map(fn ($d) => mb_substr(self::DIAS[(int) $d] ?? '', 0, 3))->implode(', ');
    }
}

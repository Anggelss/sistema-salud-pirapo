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

    protected $fillable = ['user_id', 'numero_registro', 'servicio', 'consultorio', 'hora_inicio', 'hora_fin', 'dias', 'tipos_atencion', 'guardia'];
    protected $casts = ['dias' => 'array', 'tipos_atencion' => 'array', 'guardia' => 'boolean'];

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

    /** Turno: Guardia (Urgencias) o, según la hora de inicio, Mañana (antes de 12:00), Tarde (hasta 18:00) o Noche. */
    public function getTurnoAttribute(): string
    {
        if ($this->guardia) {
            return 'Guardia';
        }
        $inicio = substr($this->hora_inicio, 0, 5);
        return $inicio < '12:00' ? 'Mañana' : ($inicio < '18:00' ? 'Tarde' : 'Noche');
    }

    /** ¿Atiende este tipo de atención? Urgencia solo la Guardia; los demás tipos, según lo configurado. */
    public function atiendeTipo(string $tipo): bool
    {
        if ($tipo === 'Urgencia') {
            return (bool) $this->guardia;
        }
        $tipos = $this->tipos_atencion ?? ['Externa', 'Teleconsulta', 'Extramural', 'Domiciliaria'];
        return !$this->guardia && in_array($tipo, $tipos, true);
    }

    /** Profesionales habilitados HOY para un tipo de atención (la grilla de "Ver horarios"). */
    public static function disponiblesParaAtencion(string $tipo)
    {
        return static::with(['user', 'permisos' => fn ($q) => $q->where('hasta', '>=', now())])
            ->get()
            ->filter(fn ($p) => $p->atiendeHoy() && $p->atiendeTipo($tipo))
            ->sortBy(fn ($p) => $p->user->name)
            ->values();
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

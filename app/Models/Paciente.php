<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Paciente extends Model
{
    protected $fillable = [
        'tipo_documento', 'numero_documento', 'primer_nombre', 'segundo_nombre',
        'primer_apellido', 'segundo_apellido', 'apellido_casada', 'fecha_nacimiento',
        'sexo', 'nacionalidad', 'departamento', 'distrito', 'barrio', 'direccion',
        'telefono', 'seguro_medico',
        // Datos de Admisión (manual HIS)
        'paciente_desconocido', 'pais_nacimiento', 'departamento_nacimiento', 'distrito_nacimiento',
        'estado_conyugal', 'area', 'numero_casa', 'referencia', 'sector', 'manzana', 'residencia_ocasional',
        'telefono_alternativo', 'email', 'proteccion_privacidad', 'codigo_privacidad', 'pueblo_indigena',
        'nivel_educativo', 'situacion_laboral', 'ocupacion', 'profesion',
        // Baja (un paciente nunca se elimina)
        'activo', 'fecha_baja', 'motivo_baja', 'observacion_baja', 'baja_por',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'paciente_desconocido' => 'boolean',
        'proteccion_privacidad' => 'boolean',
        'activo' => 'boolean',
        'fecha_baja' => 'datetime',
    ];

    public const MOTIVOS_BAJA = [
        'FALLECIMIENTO',
        'TRASLADO A OTRA LOCALIDAD O SERVICIO',
        'REGISTRO DUPLICADO',
        'OTRO MOTIVO',
    ];

    protected static function booted(): void
    {
        // Un paciente NUNCA se elimina: se da de baja para conservar el historial del ex paciente
        static::deleting(function () {
            throw new \LogicException('Un paciente no se puede eliminar. Debe darse de baja para conservar su historial.');
        });
    }

    public function bajaPor()
    {
        return $this->belongsTo(User::class, 'baja_por');
    }

    public function getDeBajaAttribute(): bool
    {
        return $this->activo === false;
    }

    public function scopeActivos($consulta)
    {
        return $consulta->where('activo', true);
    }

    public function atenciones()
    {
        return $this->hasMany(Atencion::class);
    }

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }

    /** "PÉREZ DÍAZ, Juan Carlos" */
    public function getNombreCompletoAttribute(): string
    {
        $apellidos = trim("{$this->primer_apellido} {$this->segundo_apellido}");
        $nombres = trim("{$this->primer_nombre} {$this->segundo_nombre}");
        return mb_strtoupper($apellidos) . ', ' . $nombres;
    }

    // ---------- Códigos que genera el sistema (manual HIS) ----------

    /** Iniciales de los nombres y apellidos que se hayan cargado. Ej.: Ruth Noelia González Duré => RNGD */
    public static function iniciales(?string ...$partes): string
    {
        return collect($partes)->filter(fn ($p) => $p !== null && trim($p) !== '')
            ->map(fn ($p) => mb_strtoupper(Str::ascii(mb_substr(trim($p), 0, 1))))
            ->implode('');
    }

    /** Sin documento, datos conocidos: iniciales + fecha de nacimiento + código HIS. Ej.: MP01012026_1824 */
    public static function codigoProvisorio(array $n, Carbon $nacimiento): string
    {
        return self::iniciales($n['primer_nombre'] ?? null, $n['segundo_nombre'] ?? null, $n['primer_apellido'] ?? null, $n['segundo_apellido'] ?? null)
            . $nacimiento->format('dmY') . '_' . config('his.establecimiento.codigo');
    }

    /** Paciente desconocido: PP + día y mes de admisión + año de nacimiento + código HIS. Ej.: PP12021985_1824 */
    public static function codigoDesconocido(int $anioNacimiento): string
    {
        return 'PP' . now()->format('dm') . $anioNacimiento . '_' . config('his.establecimiento.codigo');
    }

    /** Protección de privacidad: iniciales + día y mes de nacimiento. Ej.: RNGD0401 */
    public static function codigoPrivacidad(array $n, Carbon $nacimiento): string
    {
        return self::iniciales($n['primer_nombre'] ?? null, $n['segundo_nombre'] ?? null, $n['primer_apellido'] ?? null, $n['segundo_apellido'] ?? null)
            . $nacimiento->format('dm');
    }

    /** Nombre que se muestra en pantallas públicas: si tiene protección de privacidad, solo el código. */
    public function getNombreProtegidoAttribute(): string
    {
        return $this->proteccion_privacidad && $this->codigo_privacidad ? $this->codigo_privacidad : $this->nombre_completo;
    }

    public function getEdadAttribute(): int
    {
        return $this->fecha_nacimiento->age;
    }

    /** Busca por documento, nombre o apellido. */
    public function scopeBuscar($consulta, ?string $texto)
    {
        if (!$texto) {
            return $consulta;
        }
        return $consulta->where(function ($q) use ($texto) {
            $q->where('numero_documento', 'like', "%$texto%")
              ->orWhere('primer_nombre', 'like', "%$texto%")
              ->orWhere('segundo_nombre', 'like', "%$texto%")
              ->orWhere('primer_apellido', 'like', "%$texto%")
              ->orWhere('segundo_apellido', 'like', "%$texto%");
        });
    }
}

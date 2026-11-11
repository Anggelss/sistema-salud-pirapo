<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = [
        'tipo_documento', 'numero_documento', 'primer_nombre', 'segundo_nombre',
        'primer_apellido', 'segundo_apellido', 'apellido_casada', 'fecha_nacimiento',
        'sexo', 'nacionalidad', 'departamento', 'distrito', 'barrio', 'direccion',
        'telefono', 'seguro_medico',
    ];

    protected $casts = ['fecha_nacimiento' => 'date'];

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

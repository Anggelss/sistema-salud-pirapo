<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Roles: sirven de punto de partida. Los accesos finales los decide el administrador por usuario.
    public const ROLES = [
        'admin'      => 'Administrador',
        'admision'   => 'Recepción / Admisión',
        'enfermeria' => 'Enfermería',
        'medico'     => 'Médico',
        'otro'       => 'Otro personal',
    ];

    protected $fillable = ['name', 'cedula', 'password', 'rol', 'accesos', 'activo'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['accesos' => 'array', 'activo' => 'boolean'];
    }

    /**
     * Lista de accesos que tiene el usuario ahora:
     *  - administrador: todos
     *  - con accesos personalizados: los que eligió el administrador
     *  - sin personalizar: los estándar de su rol
     */
    public function accesosEfectivos(): array
    {
        if ($this->rol === 'admin') {
            return array_keys(config('accesos.permisos'));
        }
        if (is_array($this->accesos)) {
            return $this->accesos;
        }
        return config('accesos.por_rol.' . $this->rol, []);
    }

    /** ¿Tiene al menos uno de estos accesos? Ej.: $user->tiene('pacientes.ver') */
    public function tiene(string ...$claves): bool
    {
        if (!$this->activo) {
            return false;
        }
        return count(array_intersect($claves, $this->accesosEfectivos())) > 0;
    }

    public function profesional()
    {
        return $this->hasOne(Profesional::class);
    }

    public function getRolTextoAttribute(): string
    {
        return self::ROLES[$this->rol] ?? $this->rol;
    }
}

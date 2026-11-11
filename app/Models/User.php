<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Roles del sistema y su nombre para mostrar
    public const ROLES = [
        'admin'      => 'Administrador',
        'admision'   => 'Admisión',
        'enfermeria' => 'Enfermería',
        'medico'     => 'Médico',
    ];

    protected $fillable = ['name', 'cedula', 'password', 'rol'];
    protected $hidden = ['password', 'remember_token'];

    /** ¿Puede este usuario entrar a un módulo? El administrador entra siempre. */
    public function puede(string ...$roles): bool
    {
        return $this->rol === 'admin' || in_array($this->rol, $roles, true);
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

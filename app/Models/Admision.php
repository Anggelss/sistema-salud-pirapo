<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admision extends Model
{
    use HasFactory;

    protected $table = 'admisiones';

    protected $fillable = [
        'paciente_id',
        'user_id',
        'fecha_admision',
        'motivo_consulta',
        'tipo_atencion',
        'estado',
        'observaciones'
    ];

    // Relación con el Paciente
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    // Relación con el Usuario (Personal que registra)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
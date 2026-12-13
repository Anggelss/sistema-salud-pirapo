<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Profesional;
use App\Models\Turno;
use Illuminate\Http\Request;

class HorarioProfesionalController extends Controller
{
    /**
     * Grilla de profesionales que atienden HOY, separada en Turno Mañana y Turno Tarde.
     * Solo muestra el día en curso (no fechas pasadas ni futuras).
     */
    public function index(Request $request)
    {
        $servicio = $request->input('servicio', '');

        $profesionales = Profesional::with([
                'user',
                'permisos' => fn ($q) => $q->where('hasta', '>=', now()), // solo permisos vigentes o próximos
            ])
            ->when($servicio, fn ($q) => $q->where('servicio', $servicio))
            ->get()
            ->filter(fn ($p) => $p->atiendeHoy())
            ->sortBy(fn ($p) => $p->user->name)
            ->values();

        // Cantidad de pacientes admitidos hoy, por profesional
        $admitidos = Atencion::whereDate('created_at', today())
            ->whereNotNull('medico_id')
            ->selectRaw('medico_id, COUNT(*) as total')
            ->groupBy('medico_id')
            ->pluck('total', 'medico_id');

        // Pacientes con turno agendado hoy y todavía sin confirmar (sin admitir)
        $agendados = Turno::whereDate('fecha', today())
            ->where('estado', 'pendiente')
            ->selectRaw('medico_id, COUNT(*) as total')
            ->groupBy('medico_id')
            ->pluck('total', 'medico_id');

        return view('horarios.index', [
            'servicio' => $servicio,
            'servicios' => Profesional::SERVICIOS,
            'manana' => $profesionales->filter(fn ($p) => $p->turno === 'Mañana'),
            'tarde' => $profesionales->filter(fn ($p) => $p->turno === 'Tarde'),
            'noche' => $profesionales->filter(fn ($p) => $p->turno === 'Noche'),
            'guardia' => $profesionales->filter(fn ($p) => $p->turno === 'Guardia'),
            'admitidos' => $admitidos,
            'agendados' => $agendados,
        ]);
    }
}

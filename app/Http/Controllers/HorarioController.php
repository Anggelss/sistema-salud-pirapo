<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Cita;
use App\Models\HorarioProfesional;
use App\Models\Profesional;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HorarioController extends Controller
{
    /**
     * Horario de profesionales: grilla del día en curso organizada por turnos.
     * (No se pueden consultar fechas anteriores ni futuras.)
     */
    public function index(Request $request)
    {
        $hoy      = Carbon::today();
        $dow      = $hoy->dayOfWeek;
        $servicio = $request->query('servicio');

        $profesionales = Profesional::where('activo', true)
            ->whereHas('horarios', fn ($h) => $h->where('dia_semana', $dow))
            ->when($servicio, fn ($q) => $q->where('servicio', $servicio))
            ->with([
                'horarios' => fn ($h) => $h->where('dia_semana', $dow)->orderBy('hora_inicio'),
                'permisos' => fn ($p) => $p->where('desde', '<=', $hoy->copy()->endOfDay())
                                            ->where('hasta', '>=', $hoy->copy()->startOfDay())
                                            ->orderBy('desde'),
            ])
            ->orderBy('servicio')->orderBy('nombre')
            ->get();

        $admitidos = Atencion::whereDate('created_at', $hoy)
            ->whereNotNull('profesional_id')
            ->select('profesional_id', DB::raw('count(*) as total'))
            ->groupBy('profesional_id')
            ->pluck('total', 'profesional_id');

        $agendados = Cita::whereDate('fecha', $hoy)
            ->where('estado', 'Agendada')
            ->select('profesional_id', DB::raw('count(*) as total'))
            ->groupBy('profesional_id')
            ->pluck('total', 'profesional_id');

        // Grilla: turno => [ [profesional, horario], ... ]
        $grilla = array_fill_keys(HorarioProfesional::TURNOS, []);
        foreach ($profesionales as $p) {
            foreach ($p->horarios as $h) {
                $grilla[$h->turno][] = ['profesional' => $p, 'horario' => $h];
            }
        }

        return view('dashboard', [
            'vista'      => 'horarios',
            'hoy'        => $hoy,
            'grilla'     => $grilla,
            'admitidos'  => $admitidos,
            'agendados'  => $agendados,
            'servicios'  => Profesional::orderBy('servicio')->distinct()->pluck('servicio'),
            'servicioSel'=> $servicio,
        ]);
    }
}

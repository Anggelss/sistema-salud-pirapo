<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Profesional;
use App\Models\Turno;

class DashboardController extends Controller
{
    // Pantalla de inicio: cuántos pacientes hay en cada paso del flujo
    public function index()
    {
        $user = auth()->user();

        $turnosHoy = Turno::with(['paciente', 'medico'])
            ->whereDate('fecha', today())
            ->where('estado', 'pendiente')
            ->when($user->rol === 'medico', fn ($q) => $q->where('medico_id', $user->id))
            ->orderBy('hora')
            ->get();

        // Profesionales que atienden hoy y cuántos de ellos están de permiso
        $profesionalesHoy = Profesional::with(['permisos' => fn ($q) => $q->where('hasta', '>=', now())])
            ->get()->filter(fn ($p) => $p->atiendeHoy());

        return view('dashboard', [
            'profesionalesHoy' => $profesionalesHoy->count(),
            'profesionalesPermiso' => $profesionalesHoy->filter(fn ($p) => $p->permiso_hoy)->count(),
            'esperaPreconsulta' => Atencion::where('estado', 'A')->count(),
            'esperaConsulta' => Atencion::where('estado', 'P')->count(),
            'atendidosHoy' => Atencion::where('estado', 'C')->whereDate('updated_at', today())->count(),
            'totalPacientes' => Paciente::count(),
            'turnosHoy' => $turnosHoy,
        ]);
    }
}

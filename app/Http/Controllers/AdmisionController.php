<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Profesional;
use App\Models\Turno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdmisionController extends Controller
{
    /**
     * Pantalla única de Admisión:
     *  1) buscar al paciente por documento
     *  2) admitirlo (crea la atención)
     *  3) ver los turnos de hoy y los pacientes ya admitidos hoy
     */
    public function index(Request $request)
    {
        $paciente = null;
        $buscado = $request->filled('documento');

        if ($buscado) {
            $paciente = Paciente::where('numero_documento', trim($request->documento))->first();
        }

        return view('admision.index', [
            'profesionales' => Profesional::with(['user', 'permisos' => fn ($q) => $q->where('hasta', '>=', now())])
                ->get()->filter(fn ($p) => $p->atiendeHoy())->sortBy(fn ($p) => $p->user->name)->values(),
            'buscado' => $buscado,
            'paciente' => $paciente,
            'turnosHoy' => Turno::with(['paciente', 'medico'])
                ->whereDate('fecha', today())->where('estado', 'pendiente')->orderBy('hora')->get(),
            'admitidosHoy' => Atencion::with('paciente')
                ->whereDate('created_at', today())->latest()->get(),
        ]);
    }

    // Registra la admisión: el paciente pasa a la lista de Preconsulta
    public function store(Request $request)
    {
        $datos = $request->validate([
            'paciente_id' => ['required', 'exists:pacientes,id'],
            'turno_id' => ['nullable', 'exists:turnos,id'],
            'medico_id' => ['nullable', Rule::exists('users', 'id')->where('rol', 'medico')],
            'servicio' => ['required', Rule::in(Atencion::SERVICIOS)],
            'tipo_atencion' => ['required', Rule::in(Atencion::TIPOS)],
            'motivo' => ['nullable', 'string', 'max:255'],
        ]);

        // Si el profesional está de permiso en este momento, no se le pueden admitir pacientes
        if (!empty($datos['medico_id'])) {
            $profesional = Profesional::where('user_id', $datos['medico_id'])->first();
            $permiso = $profesional?->permisoActual();
            if ($permiso) {
                return back()->withInput()->with('error', $profesional->user->name . ': ' . $permiso->mensaje);
            }
        }

        // No admitir dos veces al mismo paciente si todavía no terminó su atención
        $yaEnEspera = Atencion::where('paciente_id', $datos['paciente_id'])
            ->whereIn('estado', ['A', 'P'])->exists();

        if ($yaEnEspera) {
            return redirect()->route('admision.index')
                ->with('error', 'Ese paciente ya está admitido y todavía no terminó su atención.');
        }

        DB::transaction(function () use ($datos) {
            Atencion::create($datos + ['estado' => 'A']);

            // Si venía con turno, el turno queda como "admitido"
            if (!empty($datos['turno_id'])) {
                Turno::whereKey($datos['turno_id'])->update(['estado' => 'admitido']);
            }
        });

        return redirect()->route('admision.index')
            ->with('success', 'Paciente admitido. Ya aparece en la lista de Preconsulta.');
    }
}

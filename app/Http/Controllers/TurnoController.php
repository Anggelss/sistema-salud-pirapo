<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Rules\TextoLimpio;
use App\Models\Turno;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TurnoController extends Controller
{
    // Lista de turnos (el médico solo ve los suyos)
    public function index(Request $request)
    {
        $user = auth()->user();

        $turnos = Turno::with(['paciente', 'medico'])
            ->when($user->rol === 'medico', fn ($q) => $q->where('medico_id', $user->id))
            ->when($request->fecha, fn ($q) => $q->whereDate('fecha', $request->fecha))
            ->orderBy('fecha')->orderBy('hora')
            ->paginate(15)->withQueryString();

        return view('turnos.index', compact('turnos'));
    }

    public function create(Request $request)
    {
        return view('turnos.create', [
            'pacientes' => Paciente::activos()->orderBy('primer_apellido')->orderBy('primer_nombre')->get(),
            'medicos' => User::where('rol', 'medico')->orderBy('name')->get(),
            'paciente_id' => $request->paciente_id,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'paciente_id' => ['required', Rule::exists('pacientes', 'id')->where('activo', true)],
            'medico_id' => ['required', Rule::exists('users', 'id')->where('rol', 'medico')],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'motivo' => ['nullable', 'string', 'max:255', new TextoLimpio],
        ]);

        // Evita dos turnos al mismo médico a la misma hora
        if (!in_array($datos['hora'], Turno::horariosLibres($datos['medico_id'], $datos['fecha']))) {
            throw ValidationException::withMessages(['hora' => 'Ese horario ya no está disponible para el médico elegido.']);
        }

        Turno::create($datos);

        return redirect()->route('turnos.index')->with('success', 'Turno asignado correctamente.');
    }

    public function cancelar(Turno $turno)
    {
        if ($turno->estado === 'pendiente') {
            $turno->update(['estado' => 'cancelado']);
        }

        return back()->with('success', 'Turno cancelado.');
    }

    // Lo usa el JavaScript del formulario: devuelve las horas libres en formato JSON
    public function horarios(Request $request)
    {
        $request->validate(['medico_id' => ['required', 'integer'], 'fecha' => ['required', 'date']]);

        return response()->json(Turno::horariosLibres((int) $request->medico_id, $request->fecha));
    }
}

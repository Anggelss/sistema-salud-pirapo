<?php

namespace App\Http\Controllers;

use App\Http\Requests\PacienteRequest;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PacienteController extends Controller
{
    // Lista con buscador (documento, nombre o apellido)
    public function index(Request $request)
    {
        // Por defecto solo los activos; al buscar por nombre o documento aparecen también los dados de baja
        $estado = $request->input('estado', $request->filled('q') ? 'todos' : 'activos');

        $pacientes = Paciente::buscar($request->q)
            ->when($estado === 'activos', fn ($q) => $q->where('activo', true))
            ->when($estado === 'baja', fn ($q) => $q->where('activo', false))
            ->orderBy('primer_apellido')->orderBy('primer_nombre')
            ->paginate(10)->withQueryString();

        return view('pacientes.index', compact('pacientes', 'estado'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(PacienteRequest $request)
    {
        $paciente = Paciente::create($request->validated());

        return redirect()->route('pacientes.show', $paciente)->with('success', 'Paciente registrado correctamente.');
    }

    // Ficha del paciente con todo su historial de atenciones
    public function show(Paciente $paciente)
    {
        $paciente->load(['bajaPor', 'atenciones' => fn ($q) => $q->latest(), 'atenciones.consulta.medico']);

        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(PacienteRequest $request, Paciente $paciente)
    {
        $paciente->update($request->validated());

        return redirect()->route('pacientes.show', $paciente)->with('success', 'Datos del paciente actualizados.');
    }

    /** Dar de baja: el paciente deja de poder admitirse, pero su historial se conserva para siempre. */
    public function baja(Request $request, Paciente $paciente)
    {
        $datos = $request->validate([
            'motivo_baja' => ['required', Rule::in(Paciente::MOTIVOS_BAJA)],
            'observacion_baja' => ['nullable', 'string', 'max:500'],
        ], ['motivo_baja.required' => 'Seleccione el motivo de la baja.']);

        if (!$paciente->activo) {
            return back()->with('error', 'El paciente ya está dado de baja.');
        }
        if ($paciente->atenciones()->whereIn('estado', ['A', 'P', 'R'])->exists()) {
            return back()->with('error', 'El paciente tiene una atención en curso. Cancélela o finalícela antes de darlo de baja.');
        }

        $paciente->update([
            'activo' => false,
            'fecha_baja' => now(),
            'motivo_baja' => $datos['motivo_baja'],
            'observacion_baja' => $datos['observacion_baja'] ?? null,
            'baja_por' => auth()->id(),
        ]);

        return redirect()->route('pacientes.show', $paciente)->with('success', 'Paciente dado de baja. Su historial se conserva.');
    }

    /** Reactivar, por ejemplo si la baja fue un error. */
    public function reactivar(Paciente $paciente)
    {
        $paciente->update(['activo' => true, 'fecha_baja' => null, 'motivo_baja' => null, 'observacion_baja' => null, 'baja_por' => null]);

        return redirect()->route('pacientes.show', $paciente)->with('success', 'Paciente reactivado.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\PacienteRequest;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    // Lista con buscador (documento, nombre o apellido)
    public function index(Request $request)
    {
        $pacientes = Paciente::buscar($request->q)
            ->orderBy('primer_apellido')->orderBy('primer_nombre')
            ->paginate(10)->withQueryString();

        return view('pacientes.index', compact('pacientes'));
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
        $paciente->load(['atenciones' => fn ($q) => $q->latest(), 'atenciones.consulta.medico']);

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

    public function destroy(Paciente $paciente)
    {
        $paciente->delete();

        return redirect()->route('pacientes.index')->with('success', 'Paciente eliminado.');
    }
}

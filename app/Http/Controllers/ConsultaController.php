<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConsultaController extends Controller
{
    // Pacientes con preconsulta hecha, esperando al médico
    public function index()
    {
        $atenciones = Atencion::with(['paciente', 'preconsulta'])->where('estado', 'P')->oldest()->get();

        return view('consulta.index', compact('atenciones'));
    }

    // Formulario del médico
    public function edit(Atencion $atencion)
    {
        if ($atencion->estado === 'C') {
            return redirect()->route('consulta.show', $atencion);
        }
        if ($atencion->estado === 'A') {
            return redirect()->route('consulta.index')->with('error', 'Primero hay que cargar la preconsulta de ese paciente.');
        }

        $atencion->load(['paciente', 'preconsulta']);

        return view('consulta.edit', compact('atencion'));
    }

    // Guarda el diagnóstico y finaliza la atención
    public function update(Request $request, Atencion $atencion)
    {
        if ($atencion->estado !== 'P') {
            return redirect()->route('consulta.index')->with('error', 'Esa atención no está lista para consulta.');
        }

        $datos = $request->validate([
            'anamnesis' => ['nullable', 'string'],
            'codigo_cie10' => ['required', 'string', 'max:200'],
            'tipo_diagnostico' => ['required', Rule::in(array_keys(Consulta::TIPOS_DIAGNOSTICO))],
            'observacion' => ['nullable', 'string'],
            'indicaciones' => ['nullable', 'string'],
            'destino_paciente' => ['required', Rule::in(array_keys(Consulta::DESTINOS))],
        ]);

        DB::transaction(function () use ($atencion, $datos) {
            Consulta::create($datos + ['atencion_id' => $atencion->id, 'medico_id' => auth()->id()]);
            $atencion->update(['estado' => 'C']);
        });

        return redirect()->route('consulta.show', $atencion)->with('success', 'Consulta guardada. Atención finalizada.');
    }

    // Vista de solo lectura de una consulta ya realizada
    public function show(Atencion $atencion)
    {
        $atencion->load(['paciente', 'preconsulta', 'consulta.medico']);

        if (!$atencion->consulta) {
            return redirect()->route('pacientes.show', $atencion->paciente)->with('error', 'Esa atención todavía no tiene consulta.');
        }

        return view('consulta.show', compact('atencion'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Consulta;
use App\Models\ConsultaDiagnostico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with(['paciente', 'preconsulta', 'medico'])->where('estado', 'P');
        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);
            $query->whereHas('paciente', fn ($q) => $q->where('numero_documento', 'like', "%{$buscar}%")
                ->orWhere('primer_nombre', 'like', "%{$buscar}%")
                ->orWhere('primer_apellido', 'like', "%{$buscar}%"));
        }
        $atenciones = $query->orderBy('orden')->orderBy('created_at')->get();
        return view('consulta.index', compact('atenciones'));
    }

    public function edit(Atencion $atencion)
    {
        if ($atencion->estado === 'C') return redirect()->route('consulta.show', $atencion);
        if ($atencion->estado !== 'P') return redirect()->route('consulta.index')->with('error', 'Primero debe completarse la preconsulta.');
        $atencion->load(['paciente.atenciones.consulta.diagnosticos', 'preconsulta', 'consulta.diagnosticos']);
        return view('consulta.edit', compact('atencion'));
    }

    public function update(Request $request, Atencion $atencion)
    {
        if ($atencion->estado !== 'P') return redirect()->route('consulta.index')->with('error', 'La atención no está pendiente de consulta.');
        $datos = $request->validate([
            'anamnesis' => ['nullable', 'string'],
            'historia_actual' => ['nullable', 'string'],
            'impresion_diagnostica' => ['nullable', 'string'],
            'evolucion' => ['nullable', 'string'],
            'codigo_cie10' => ['required', 'string', 'max:30'],
            'nombre_diagnostico' => ['required', 'string', 'max:180'],
            'tipo_diagnostico' => ['required', Rule::in(array_keys(Consulta::TIPOS_DIAGNOSTICO))],
            'observacion' => ['nullable', 'string'],
            'indicaciones' => ['nullable', 'string'],
            'destino_paciente' => ['required', Rule::in(array_keys(Consulta::DESTINOS))],
        ]);
        DB::transaction(function () use ($atencion, $datos) {
            $consulta = Consulta::create([
                'atencion_id' => $atencion->id,
                'medico_id' => auth()->id(),
                'anamnesis' => $datos['anamnesis'] ?? null,
                'historia_actual' => $datos['historia_actual'] ?? null,
                'impresion_diagnostica' => $datos['impresion_diagnostica'] ?? null,
                'evolucion' => $datos['evolucion'] ?? null,
                'codigo_cie10' => $datos['codigo_cie10'],
                'nombre_diagnostico' => $datos['nombre_diagnostico'],
                'tipo_diagnostico' => $datos['tipo_diagnostico'],
                'observacion' => $datos['observacion'] ?? null,
                'indicaciones' => $datos['indicaciones'] ?? null,
                'destino_paciente' => $datos['destino_paciente'],
            ]);
            ConsultaDiagnostico::create([
                'consulta_id' => $consulta->id,
                'codigo' => $datos['codigo_cie10'],
                'nombre' => $datos['nombre_diagnostico'],
                'es_nuevo' => $datos['tipo_diagnostico'] !== 'confirmado_repetido',
            ]);
            $atencion->update(['estado' => 'C']);
        });
        return redirect()->route('consulta.show', $atencion)->with('success', 'Consulta guardada y atención finalizada.');
    }

    public function show(Atencion $atencion)
    {
        $atencion->load(['paciente', 'preconsulta', 'consulta.medico', 'consulta.diagnosticos']);
        if (!$atencion->consulta) return redirect()->route('pacientes.show', $atencion->paciente)->with('error', 'La atención todavía no tiene consulta.');
        return view('consulta.show', compact('atencion'));
    }
}

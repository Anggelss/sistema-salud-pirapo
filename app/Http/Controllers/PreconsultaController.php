<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Preconsulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreconsultaController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with('paciente')->where('estado', 'A');
        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);
            $query->whereHas('paciente', fn ($q) => $q->where('numero_documento', 'like', "%{$buscar}%")
                ->orWhere('primer_nombre', 'like', "%{$buscar}%")
                ->orWhere('primer_apellido', 'like', "%{$buscar}%"));
        }
        if ($request->filled('tipo_atencion')) $query->where('tipo_atencion', $request->tipo_atencion);
        $atenciones = $query->orderByRaw("CASE WHEN tipo_atencion = 'Urgencia' THEN 0 ELSE 1 END")
            ->orderBy('orden')->orderBy('created_at')->get();
        return view('preconsulta.index', compact('atenciones'));
    }

    public function edit(Atencion $atencion)
    {
        if ($atencion->estado !== 'A') return redirect()->route('preconsulta.index')->with('error', 'La atención ya avanzó a otra etapa.');
        $atencion->load(['paciente', 'preconsulta']);
        return view('preconsulta.edit', compact('atencion'));
    }

    public function update(Request $request, Atencion $atencion)
    {
        if ($atencion->estado !== 'A') return redirect()->route('preconsulta.index')->with('error', 'La atención ya avanzó a otra etapa.');
        $datos = $request->validate([
            'embarazada' => ['nullable', 'in:Sí,No'],
            'fum' => ['nullable', 'date', 'before_or_equal:today'],
            'semanas_gestacion' => ['nullable', 'integer', 'between:1,45'],
            'temperatura' => ['nullable', 'numeric', 'between:30,45'],
            'presion_arterial' => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'frecuencia_respiratoria' => ['nullable', 'integer', 'between:1,100'],
            'pulso' => ['nullable', 'integer', 'between:1,250'],
            'saturacion_oxigeno' => ['nullable', 'integer', 'between:50,100'],
            'peso' => ['nullable', 'numeric', 'between:0.5,400'],
            'talla' => ['nullable', 'numeric', 'between:20,250'],
            'circunferencia_abdominal' => ['nullable', 'numeric', 'between:10,250'],
            'motivo_consulta' => ['nullable', 'string', 'max:255'],
        ]);
        if (!empty($datos['peso']) && !empty($datos['talla'])) {
            $metros = (float) $datos['talla'] / 100;
            $datos['imc'] = round((float) $datos['peso'] / ($metros * $metros), 1);
        }
        DB::transaction(function () use ($atencion, $datos) {
            Preconsulta::updateOrCreate(['atencion_id' => $atencion->id], $datos);
            $atencion->update(['estado' => 'P']);
        });
        return redirect()->route('preconsulta.index')->with('success', 'Preconsulta guardada. El paciente pasó a Consulta.');
    }
}

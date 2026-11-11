<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Preconsulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreconsultaController extends Controller
{
    // Pacientes admitidos que esperan que les tomen los signos vitales
    public function index()
    {
        $atenciones = Atencion::with('paciente')->where('estado', 'A')->oldest()->get();

        return view('preconsulta.index', compact('atenciones'));
    }

    public function edit(Atencion $atencion)
    {
        if ($atencion->estado === 'C') {
            return redirect()->route('preconsulta.index')->with('error', 'Esa atención ya fue finalizada.');
        }

        $atencion->load(['paciente', 'preconsulta']);

        return view('preconsulta.edit', compact('atencion'));
    }

    // Guarda los signos vitales y pasa el paciente a la lista de Consulta
    public function update(Request $request, Atencion $atencion)
    {
        if ($atencion->estado === 'C') {
            return redirect()->route('preconsulta.index')->with('error', 'Esa atención ya fue finalizada.');
        }

        $datos = $request->validate([
            'temperatura' => ['nullable', 'numeric', 'between:30,45'],
            'presion_arterial' => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'peso' => ['nullable', 'numeric', 'between:0.5,400'],
            'talla' => ['nullable', 'integer', 'between:20,250'],
            'saturacion_oxigeno' => ['nullable', 'integer', 'between:50,100'],
            'motivo_consulta' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($atencion, $datos) {
            Preconsulta::updateOrCreate(['atencion_id' => $atencion->id], $datos);
            $atencion->update(['estado' => 'P']);
        });

        return redirect()->route('preconsulta.index')
            ->with('success', 'Signos vitales guardados. El paciente pasó a Consulta.');
    }
}

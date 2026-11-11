<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // Producción por rango de fechas (por defecto, hoy)
    public function index(Request $request)
    {
        $inicio = $request->input('fecha_inicio', today()->toDateString());
        $fin = $request->input('fecha_fin', today()->toDateString());
        if ($inicio > $fin) {
            [$inicio, $fin] = [$fin, $inicio];
        }

        $atenciones = Atencion::with(['paciente', 'preconsulta', 'consulta.medico'])
            ->whereDate('created_at', '>=', $inicio)
            ->whereDate('created_at', '<=', $fin)
            ->oldest()->get();

        // Resúmenes calculados sobre la misma lista
        $porEstado = $atenciones->groupBy('estado')->map->count();
        $porServicio = $atenciones->groupBy('servicio')->map->count()->sortDesc();
        $topDiagnosticos = $atenciones->pluck('consulta')->filter()
            ->groupBy('codigo_cie10')->map->count()->sortDesc()->take(5);

        return view('reportes.index', compact('atenciones', 'inicio', 'fin', 'porEstado', 'porServicio', 'topDiagnosticos'));
    }
}

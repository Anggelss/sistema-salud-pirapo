<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $inicio = $request->input('fecha_inicio', today()->toDateString());
        $fin = $request->input('fecha_fin', today()->toDateString());
        if ($inicio > $fin) [$inicio, $fin] = [$fin, $inicio];
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin') && now()->parse($inicio)->diffInDays(now()->parse($fin)) > 31) {
            throw ValidationException::withMessages(['fecha_fin' => 'Para este reporte el período no puede superar 31 días.']);
        }
        $query = Atencion::with(['paciente', 'preconsulta', 'consulta.medico', 'consulta.diagnosticos'])
            ->whereDate('created_at', '>=', $inicio)->whereDate('created_at', '<=', $fin);
        if ($request->filled('sexo')) $query->whereHas('paciente', fn ($q) => $q->where('sexo', $request->sexo));
        if ($request->filled('tipo_atencion')) $query->where('tipo_atencion', $request->tipo_atencion);
        $atenciones = $query->oldest()->get();
        $porEstado = $atenciones->groupBy('estado')->map->count();
        $porServicio = $atenciones->groupBy('servicio')->map->count()->sortDesc();
        $topDiagnosticos = $atenciones->flatMap(fn ($a) => $a->consulta?->diagnosticos ?? collect())
            ->groupBy(fn ($d) => $d->codigo . ' - ' . $d->nombre)->map->count()->sortDesc()->take(10);
        $porDocumento = $atenciones->where('estado', 'C')->groupBy(fn ($a) => $a->paciente->tipo_documento)->map->count();
        $pacientesSinPreconsulta = $atenciones->filter(fn ($a) => !$a->preconsulta)->count();
        return view('reportes.index', compact('atenciones', 'inicio', 'fin', 'porEstado', 'porServicio', 'topDiagnosticos', 'porDocumento', 'pacientesSinPreconsulta'));
    }
}

<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Atencion;
use App\Models\Profesional;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Lógica común de las listas de pacientes de Preconsulta y Consulta
 * (búsqueda por documento / nombre, filtros, "Ayer", paginación y priorización por cita).
 */
trait ListaAtenciones
{
    protected function datosListado(Request $request, array $opts = []): array
    {
        $ayer  = $request->boolean('ayer');
        $fecha = $ayer ? Carbon::yesterday() : Carbon::today();

        $q = Atencion::with(['paciente', 'profesional', 'preconsulta'])
            ->whereDate('created_at', $fecha);

        // "Ayer" muestra únicamente atenciones de tipo Urgencia
        if ($ayer || !empty($opts['solo_urgencia'])) {
            $q->where('tipo_atencion', 'Urgencia');
        }

        if (!empty($opts['solo_con_rac'])) {
            $q->whereNotNull('nivel_urgencia');
        }

        // Por defecto solo pendientes de preconsulta; "Todos pacientes" muestra también los que ya la completaron
        if (!empty($opts['solo_pendientes_preconsulta']) && !$request->boolean('todos')) {
            $q->where('estado', 'A');
        }

        // Profesional: el médico logueado solo ve a sus pacientes
        $profesionalId = $opts['profesional_id'] ?? $request->query('profesional_id');
        if ($profesionalId) {
            $q->where('profesional_id', $profesionalId);
        }

        if ($doc = trim((string) $request->query('documento'))) {
            $q->whereHas('paciente', fn ($p) => $p->where('numero_documento', 'like', "%{$doc}%"));
        }

        if ($nombre = trim((string) $request->query('nombre'))) {
            foreach (preg_split('/\s+/', $nombre) as $palabra) {
                $q->whereHas('paciente', function ($p) use ($palabra) {
                    $p->where(function ($w) use ($palabra) {
                        $w->where('primer_nombre', 'like', "%{$palabra}%")
                          ->orWhere('segundo_nombre', 'like', "%{$palabra}%")
                          ->orWhere('primer_apellido', 'like', "%{$palabra}%")
                          ->orWhere('segundo_apellido', 'like', "%{$palabra}%");
                    });
                });
            }
        }

        if ($servicio = $request->query('servicio')) {
            $q->where(function ($w) use ($servicio) {
                $w->where('servicio', $servicio)
                  ->orWhereHas('profesional', fn ($p) => $p->where('servicio', $servicio));
            });
        }

        if ($turno = $request->query('turno')) {
            $dow = $fecha->dayOfWeek;
            $q->whereHas('profesional.horarios', fn ($h) => $h->where('dia_semana', $dow)->where('turno', $turno));
        }

        $items = $q->get();

        // Orden: con cita a 10 min o menos primero, luego (urgencias) por gravedad RAC y luego por número de orden.
        // Si el usuario hace clic en "Orden" se ordena solo por número de admisión.
        $soloOrden  = $request->boolean('orden');
        $niveles    = array_keys(Atencion::NIVELES_URGENCIA);
        $items = $items->sort(function (Atencion $a, Atencion $b) use ($soloOrden, $niveles) {
            $clave = function (Atencion $x) use ($soloOrden, $niveles) {
                if ($soloOrden) {
                    return [$x->numero_orden ?? PHP_INT_MAX, $x->id];
                }
                $rac = $x->nivel_urgencia ? array_search($x->nivel_urgencia, $niveles) : 99;
                return [$x->prioridad_por_cita ? 0 : 1, $rac === false ? 99 : $rac, $x->numero_orden ?? PHP_INT_MAX, $x->id];
            };
            return $clave($a) <=> $clave($b);
        })->values();

        $perPage = in_array((int) $request->query('per_page'), [10, 25, 50, 100], true) ? (int) $request->query('per_page') : 10;
        $page    = LengthAwarePaginator::resolveCurrentPage();

        $atenciones = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return [
            'atenciones'   => $atenciones,
            'fechaLista'   => $fecha,
            'ayer'         => $ayer,
            'perPage'      => $perPage,
            'servicios'    => Profesional::orderBy('servicio')->distinct()->pluck('servicio'),
            'profesionales'=> Profesional::orderBy('nombre')->get(['id', 'nombre']),
            'turnos'       => ['Mañana', 'Tarde', 'Noche', 'Guardia'],
        ];
    }
}

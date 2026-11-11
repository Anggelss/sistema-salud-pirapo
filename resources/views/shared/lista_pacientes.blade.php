{{--
    Lista de pacientes reutilizable.
    Variables: $modo ('preconsulta' | 'consulta' | 'urgencias'), $rutaLista (nombre de ruta),
               $atenciones, $servicios, $profesionales, $turnos, $perPage, $ayer
--}}
@php
    $colorRac = [
        'Rojo' => ['#dc3545', '#fff'], 'Naranja' => ['#fd7e14', '#fff'], 'Amarillo' => ['#ffc107', '#212529'],
        'Verde' => ['#198754', '#fff'], 'Azul' => ['#0d6efd', '#fff'],
    ];
    $ocultarProfesional = isset($profesionalPropio) && $profesionalPropio;
    $queryOrden = array_merge(request()->query(), ['orden' => 1]);
@endphp

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route($rutaLista) }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1">Nº de documento</label>
                <input type="text" name="documento" value="{{ request('documento') }}" class="form-control" placeholder="Buscar por documento">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1">Nombre y apellido</label>
                <input type="text" name="nombre" value="{{ request('nombre') }}" class="form-control" placeholder="Buscar por nombre">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1">Turno</label>
                <select name="turno" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($turnos as $t)
                        <option value="{{ $t }}" @selected(request('turno') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1">Servicio</label>
                <select name="servicio" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($servicios as $s)
                        <option value="{{ $s }}" @selected(request('servicio') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            @unless ($ocultarProfesional)
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Profesional</label>
                    <select name="profesional_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($profesionales as $p)
                            <option value="{{ $p->id }}" @selected((string) request('profesional_id') === (string) $p->id)>{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            @endunless

            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1">Registros por página</label>
                <select name="per_page" class="form-select">
                    @foreach ([10, 25, 50, 100] as $n)
                        <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>

            @if ($modo === 'preconsulta')
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="todos" value="1" id="todos" @checked(request()->boolean('todos'))>
                        <label class="form-check-label" for="todos">Todos pacientes</label>
                    </div>
                </div>
            @endif

            <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass me-1"></i> Buscar</button>
                @if ($ayer)
                    <button type="submit" name="ayer" value="0" class="btn btn-outline-secondary">Ver hoy</button>
                @else
                    <button type="submit" name="ayer" value="1" class="btn btn-outline-secondary" title="Muestra solo atenciones de tipo Urgencia del día anterior">Ayer</button>
                @endif
                <a href="{{ route($rutaLista) }}" class="btn btn-outline-secondary">Limpiar</a>
                <span class="ms-auto text-muted small align-self-center">
                    {{ $fechaLista->format('d/m/Y') }} · {{ $atenciones->total() }} paciente(s)
                    @if ($ayer) · solo Urgencia @endif
                </span>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th title="A: pasó por Admisión · P: completó Preconsulta · C: culminó Consulta · R: pendiente de re-evaluación">Sit.</th>
                    <th>Estado</th>
                    <th><a href="{{ route($rutaLista, $queryOrden) }}" class="text-decoration-none text-reset" title="Ordenar por número de admisión">Orden <i class="fa-solid fa-arrow-down-1-9 small"></i></a></th>
                    <th>Documento</th>
                    <th>Paciente</th>
                    <th>Edad</th>
                    <th>Servicio</th>
                    <th>Profesional</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($atenciones as $a)
                    @php
                        $sigla = ['A' => 'secondary', 'P' => 'info', 'C' => 'success', 'R' => 'warning'][$a->estado] ?? 'secondary';
                    @endphp
                    <tr @class(['table-warning' => $a->prioridad_por_cita])>
                        <td><span class="badge text-bg-{{ $sigla }}">{{ $a->estado }}</span></td>
                        <td>
                            @if ($a->estado === 'C')
                                <span class="text-success fw-semibold">Atendido</span>
                            @elseif ($a->es_urgencia && $a->nivel_urgencia)
                                <span class="badge" style="background: {{ $colorRac[$a->nivel_urgencia][0] ?? '#6c757d' }}; color: {{ $colorRac[$a->nivel_urgencia][1] ?? '#fff' }}">{{ $a->nivel_urgencia }}</span>
                                <small class="text-muted d-block">Espera: {{ $a->espera_texto }}</small>
                            @elseif ($a->hora_agendada)
                                <i class="fa-regular fa-clock me-1"></i>{{ $a->hora_agendada_corta }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $a->numero_orden }}</td>
                        <td>{{ $a->paciente->numero_documento }}</td>
                        <td>
                            {{ $a->paciente->nombre_completo }}
                            @if ($a->tipo_cambiado)
                                <span class="badge text-bg-danger" title="El tipo de consulta fue modificado: falta reasignar al doctor">Reasignar</span>
                            @endif
                        </td>
                        <td>{{ $a->paciente->edad }} a.</td>
                        <td>{{ $a->servicio_nombre }}<small class="text-muted d-block">{{ $a->tipo_atencion }}</small></td>
                        <td>{{ $a->profesional->nombre ?? 'Sin asignar' }}</td>
                        <td class="text-end">
                            <a href="{{ $modo === 'preconsulta' ? route('preconsulta.edit', $a) : route('consulta.edit', $a) }}"
                               class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-pen-to-square me-1"></i>{{ $modo === 'preconsulta' ? 'Editar' : 'Atender' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="fa-regular fa-folder-open fs-3 d-block mb-2"></i>
                            No hay pacientes para los criterios seleccionados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($atenciones->hasPages())
        <div class="card-footer">{{ $atenciones->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

@push('styles')
<style>
    @media print {
        .topbar, .sidebar, .content-header, .page-footer, .no-print, .alert { display: none !important; }
        .main-content { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
        .card { box-shadow: none !important; border: 1px solid #999 !important; }
    }
    .permiso-msg { color: #dc3545; font-size: 12px; font-weight: 600; }
</style>
@endpush

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap align-items-end justify-content-between gap-3">
        <form method="GET" action="{{ route('horarios.index') }}" class="d-flex flex-wrap align-items-end gap-3 no-print">
            <div>
                <label class="form-label fw-semibold mb-1" for="servicio">Servicio</label>
                <select name="servicio" id="servicio" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los servicios</option>
                    @foreach ($servicios as $s)
                        <option value="{{ $s }}" @selected($servicioSel === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <noscript><button class="btn btn-primary">Filtrar</button></noscript>
        </form>

        <div class="text-end">
            <div class="fw-semibold">
                <i class="fa-regular fa-calendar me-1"></i>
                {{ $hoy->locale('es')->translatedFormat('l d \d\e F \d\e Y') }}
            </div>
            <small class="text-muted">Solo se muestra el día en curso.</small>
        </div>

        <button type="button" class="btn btn-outline-secondary no-print" onclick="window.print()">
            <i class="fa-solid fa-print me-1"></i> Imprimir
        </button>
    </div>
</div>

@php $hayHorarios = collect($grilla)->flatten(1)->isNotEmpty(); @endphp

@if (!$hayHorarios)
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-regular fa-calendar-xmark"></i></div>
        <h5>No hay profesionales con horario hoy</h5>
        <p class="mb-0">No se encontraron horarios de atención para el día de hoy{{ $servicioSel ? ' en el servicio ' . $servicioSel : '' }}.</p>
    </div>
@else
    @foreach ($grilla as $turno => $filas)
        @continue(empty($filas))
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                <i class="fa-solid {{ $turno === 'Guardia' ? 'fa-truck-medical' : ($turno === 'Mañana' ? 'fa-sun' : ($turno === 'Tarde' ? 'fa-cloud-sun' : 'fa-moon')) }} me-2"></i>
                Turno {{ $turno }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reg. profesional</th>
                            <th>Profesional</th>
                            <th>Servicio / especialidad</th>
                            <th>Horario</th>
                            <th class="text-center">Admitidos</th>
                            <th class="text-center">Agendados sin confirmar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($filas as $fila)
                            @php
                                $p = $fila['profesional'];
                                $h = $fila['horario'];
                                $permiso = $p->permisos->first();
                            @endphp
                            <tr>
                                <td>{{ $p->registro_profesional }}</td>
                                <td>
                                    <strong>{{ $p->nombre }}</strong>
                                    @if ($permiso)
                                        <div class="permiso-msg">
                                            El profesional se encuentra de permiso desde
                                            {{ $permiso->desde->format('d/m/Y H:i') }} hasta {{ $permiso->hasta->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $p->servicio }}</td>
                                <td>{{ $h->rango }}</td>
                                <td class="text-center"><span class="badge text-bg-primary">{{ $admitidos[$p->id] ?? 0 }}</span></td>
                                <td class="text-center"><span class="badge text-bg-warning">{{ $agendados[$p->id] ?? 0 }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
@endif

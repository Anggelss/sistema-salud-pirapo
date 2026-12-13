@extends('layouts.app')
@section('titulo', 'Horario de Profesionales')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h1 class="h3 mb-0"><i class="bi bi-calendar3-week"></i> Horario de Profesionales</h1>
    <div class="d-flex gap-2 d-print-none">
        @if(auth()->user()->rol === 'admin')
            <a href="{{ route('profesionales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-gear"></i> Gestionar profesionales</a>
        @endif
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Imprimir</button>
    </div>
</div>
<p class="text-muted">Se muestra únicamente el día en curso: {{ now()->translatedFormat('l d \d\e F \d\e Y') }}.</p>

{{-- Filtro por servicio --}}
<form method="GET" action="{{ route('horarios.index') }}" class="row g-2 align-items-center mb-4 d-print-none">
    <div class="col-auto"><label for="servicio" class="col-form-label fw-semibold">Servicio:</label></div>
    <div class="col-md-4">
        <select name="servicio" id="servicio" class="form-select" onchange="this.form.submit()">
            <option value="">TODOS</option>
            @foreach($servicios as $s)
                <option value="{{ $s }}" @selected($servicio === $s)>{{ mb_strtoupper($s) }}</option>
            @endforeach
        </select>
    </div>
</form>

@foreach([['Turno Mañana', $manana], ['Turno Tarde', $tarde], ['Turno Noche', $noche], ['Guardia', $guardia]] as [$tituloTurno, $lista])
    @continue($lista->isEmpty() && !in_array($tituloTurno, ['Turno Mañana', 'Turno Tarde']))
    <h2 class="h6 fw-bold border-bottom pb-1 mt-4">{{ $tituloTurno }}</h2>
    <div class="card mb-3">
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Cantidad de Pacientes</th>
                        <th>Pacientes agendados</th>
                        <th>Número de Registro</th>
                        <th>Nombre del Profesional</th>
                        <th>Horario</th>
                        <th>Consultorio</th>
                        <th>Servicio</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($lista as $p)
                    <tr>
                        <td class="text-center">{{ $admitidos[$p->user_id] ?? 0 }}</td>
                        <td class="text-center">{{ $agendados[$p->user_id] ?? 0 }}</td>
                        <td>{{ $p->numero_registro }}</td>
                        <td>
                            {{ mb_strtoupper($p->user->name) }}
                            @if($p->permiso_hoy)
                                <div class="text-danger">{{ $p->permiso_hoy->mensaje }}</div>
                            @endif
                        </td>
                        <td>{{ substr($p->hora_inicio, 0, 8) }} a {{ substr($p->hora_fin, 0, 8) }}</td>
                        <td class="text-center">{{ $p->consultorio ?? '—' }}</td>
                        <td>{{ mb_strtoupper($p->servicio) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">No hay profesionales atendiendo hoy en este turno.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endforeach

<p class="small text-muted">
    <b>Cantidad de pacientes:</b> admitidos hoy con ese profesional.
    <b>Pacientes agendados:</b> turnos de hoy todavía sin admitir.
</p>
@endsection

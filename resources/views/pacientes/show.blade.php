@extends('layouts.app')
@section('titulo', $paciente->nombre_completo)

@section('contenido')
@php
    $u = auth()->user();
    $tipos = ['1' => 'Cédula', '2' => 'Pasaporte', '3' => 'Sin documento'];
    $verClinico = $u->tiene('historial.ver'); // sin este acceso no se ven los diagnósticos
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $paciente->nombre_completo }}</h1>
    <div class="d-flex gap-2">
        @if($u->tiene('admision.usar') && $paciente->activo)
            <a href="{{ route('admision.editar', $paciente) }}" class="btn btn-success">Admitir</a>
        @endif
        @if($u->tiene('turnos.gestionar') && $paciente->activo)
            <a href="{{ route('turnos.create', ['paciente_id' => $paciente->id]) }}" class="btn btn-outline-primary">Dar turno</a>
        @endif
        @if($u->tiene('pacientes.editar'))
            <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-outline-secondary">Editar</a>
        @endif
        @if($u->tiene('pacientes.eliminar'))
            @if($paciente->activo)
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalBaja">Dar de baja</button>
            @else
                <form action="{{ route('pacientes.reactivar', $paciente) }}" method="POST" onsubmit="return confirm('¿Reactivar a este paciente?')">
                    @csrf
                    <button class="btn btn-success">Reactivar</button>
                </form>
            @endif
        @endif
        <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
</div>

@if($paciente->de_baja)
    <div class="alert alert-danger">
        <i class="bi bi-person-x"></i> <b>Paciente dado de baja</b> el {{ $paciente->fecha_baja?->format('d/m/Y') }}.
        Motivo: {{ $paciente->motivo_baja }}.
        @if($paciente->observacion_baja)<br>{{ $paciente->observacion_baja }}@endif
        <br><span class="small">
            @if($paciente->bajaPor)Registrado por {{ $paciente->bajaPor->name }}. @endif
            Su historial se conserva y se puede consultar. No se puede admitir ni darle turnos hasta reactivarlo.
        </span>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header fw-semibold">Datos del paciente</div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item"><b>{{ $tipos[$paciente->tipo_documento] ?? 'Documento' }}:</b> {{ $paciente->numero_documento }}</li>
                <li class="list-group-item"><b>Nacimiento:</b> {{ $paciente->fecha_nacimiento->format('d/m/Y') }} ({{ $paciente->edad }} años)</li>
                <li class="list-group-item"><b>Sexo:</b> {{ ['M' => 'Masculino', 'F' => 'Femenino', 'I' => 'Indeterminado'][$paciente->sexo] }}</li>
                <li class="list-group-item"><b>Nacionalidad:</b> {{ $paciente->nacionalidad }}</li>
                <li class="list-group-item"><b>Lugar:</b> {{ $paciente->distrito }}, {{ $paciente->departamento }}</li>
                <li class="list-group-item"><b>Barrio:</b> {{ $paciente->barrio ?? '—' }}</li>
                <li class="list-group-item"><b>Dirección:</b> {{ $paciente->direccion ?? '—' }}</li>
                <li class="list-group-item"><b>Teléfono:</b> {{ $paciente->telefono ?? '—' }}</li>
                <li class="list-group-item"><b>Seguro médico:</b> {{ $paciente->seguro_medico ?? '—' }}</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header fw-semibold">Historial de atenciones</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Fecha</th><th>Servicio</th><th>Estado</th>@if($verClinico)<th>Diagnóstico</th><th></th>@endif</tr></thead>
                    <tbody>
                    @forelse($paciente->atenciones as $a)
                        <tr>
                            <td>{{ $a->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $a->servicio }}<div class="small text-muted">{{ $a->tipo_atencion }}</div></td>
                            <td><span class="badge text-bg-{{ $a->color_estado }}">{{ $a->estado_texto }}</span></td>
                            @if($verClinico)
                                <td class="small">{{ $a->consulta?->codigo_cie10 ?? '—' }}</td>
                                <td class="text-end">
                                    @if($a->consulta)
                                        <a href="{{ route('consulta.show', $a) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Este paciente todavía no tiene atenciones.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@if($paciente->activo && $u->tiene('pacientes.eliminar'))
    @include('pacientes._modal_baja', ['accion' => route('pacientes.baja', $paciente), 'nombre' => $paciente->nombre_completo])
@endif
@endsection

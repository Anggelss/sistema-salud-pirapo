@extends('layouts.app')
@section('titulo', $paciente->nombre_completo)

@section('contenido')
@php
    $u = auth()->user();
    $tipos = ['1' => 'Cédula', '2' => 'Pasaporte', '3' => 'Sin documento'];
    $verClinico = $u->puede('medico', 'enfermeria'); // admisión no ve diagnósticos
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $paciente->nombre_completo }}</h1>
    <div class="d-flex gap-2">
        @if($u->puede('admision'))
            <a href="{{ route('admision.index', ['documento' => $paciente->numero_documento]) }}" class="btn btn-success">Admitir</a>
            <a href="{{ route('turnos.create', ['paciente_id' => $paciente->id]) }}" class="btn btn-outline-primary">Dar turno</a>
            <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-outline-secondary">Editar</a>
        @endif
        <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
</div>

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
@endsection

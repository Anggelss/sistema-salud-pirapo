@extends('layouts.app')
@section('titulo', 'Consulta realizada')

@section('contenido')
@php
    $pre = $atencion->preconsulta;
    $c = $atencion->consulta;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Consulta #{{ $atencion->id }}</h1>
    <div class="d-flex gap-2 d-print-none">
        <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Imprimir</button>
        @if(auth()->user()->tiene('pacientes.ver'))
            <a href="{{ route('pacientes.show', $atencion->paciente) }}" class="btn btn-outline-primary">Ficha del paciente</a>
        @endif
    </div>
</div>

<div class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-6"><b>Paciente:</b> {{ $atencion->paciente->nombre_completo }} ({{ $atencion->paciente->numero_documento }})</div>
        <div class="col-md-3"><b>Fecha:</b> {{ $c->created_at->format('d/m/Y H:i') }}</div>
        <div class="col-md-3"><b>Servicio:</b> {{ $atencion->servicio }}</div>
        <div class="col-md-6"><b>Médico:</b> {{ $c->medico->name }}</div>
    </div>
</div></div>

<div class="card mb-3">
    <div class="card-header fw-semibold">Signos vitales</div>
    <div class="card-body">
        <div class="row text-center small">
            <div class="col"><div class="text-muted">Presión</div>{{ $pre->presion_arterial ?? '—' }}</div>
            <div class="col"><div class="text-muted">Temp.</div>{{ isset($pre->temperatura) ? $pre->temperatura . ' °C' : '—' }}</div>
            <div class="col"><div class="text-muted">Peso</div>{{ isset($pre->peso) ? $pre->peso . ' kg' : '—' }}</div>
            <div class="col"><div class="text-muted">Talla</div>{{ isset($pre->talla) ? $pre->talla . ' cm' : '—' }}</div>
            <div class="col"><div class="text-muted">IMC</div>{{ $pre?->imc ?? '—' }}</div>
            <div class="col"><div class="text-muted">Sat. O₂</div>{{ isset($pre->saturacion_oxigeno) ? $pre->saturacion_oxigeno . ' %' : '—' }}</div>
        </div>
    </div>
</div>

<div class="card"><div class="card-body">
    <h6 class="text-muted">Motivo de consulta</h6>
    <p>{{ $pre->motivo_consulta ?? $atencion->motivo ?? '—' }}</p>
    <h6 class="text-muted">Anamnesis</h6>
    <p>{!! nl2br(e($c->anamnesis ?: '—')) !!}</p>
    <h6 class="text-muted">Diagnóstico</h6>
    <p><b>{{ $c->codigo_cie10 }}</b> <span class="badge text-bg-secondary">{{ \App\Models\Consulta::TIPOS_DIAGNOSTICO[$c->tipo_diagnostico] ?? $c->tipo_diagnostico }}</span>
       @if($c->observacion)<br>{{ $c->observacion }}@endif</p>
    <h6 class="text-muted">Indicaciones y tratamiento</h6>
    <p>{!! nl2br(e($c->indicaciones ?: '—')) !!}</p>
    <h6 class="text-muted">Destino</h6>
    <p class="mb-0">{{ \App\Models\Consulta::DESTINOS[$c->destino_paciente] ?? $c->destino_paciente }}</p>
</div></div>
@endsection

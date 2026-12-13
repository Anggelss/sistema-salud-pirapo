@extends('layouts.app')
@section('titulo', 'Inicio')

@section('contenido')
@php $u = auth()->user(); @endphp

<h1 class="h3 mb-1">Hola, {{ $u->name }}</h1>
<p class="text-muted">{{ now()->translatedFormat('l d \d\e F \d\e Y') }}</p>

{{-- El recorrido de un paciente: cada tarjeta es un paso --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-primary tarjeta-paso">
            <div class="card-body">
                <div class="text-primary small fw-bold">PASO 1</div>
                <h5 class="card-title"><i class="bi bi-person-vcard"></i> Admisión</h5>
                <p class="card-text text-muted small">Se busca al paciente y se registra su llegada.</p>
                @if($u->tiene('admision.usar'))
                    <a href="{{ route('admision.index') }}" class="btn btn-primary btn-sm stretched-link">Ir a Admisión</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-warning tarjeta-paso">
            <div class="card-body">
                <div class="text-warning-emphasis small fw-bold">PASO 2</div>
                <h5 class="card-title"><i class="bi bi-heart-pulse"></i> Preconsulta</h5>
                <p class="card-text text-muted small">Enfermería toma los signos vitales.</p>
                <div class="display-6">{{ $esperaPreconsulta }} <span class="fs-6 text-muted">en espera</span></div>
                @if($u->tiene('preconsulta.usar'))
                    <a href="{{ route('preconsulta.index') }}" class="btn btn-warning btn-sm mt-2 stretched-link">Ir a Preconsulta</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-success tarjeta-paso">
            <div class="card-body">
                <div class="text-success small fw-bold">PASO 3</div>
                <h5 class="card-title"><i class="bi bi-clipboard2-pulse"></i> Consulta médica</h5>
                <p class="card-text text-muted small">El médico atiende y registra el diagnóstico.</p>
                <div class="display-6">{{ $esperaConsulta }} <span class="fs-6 text-muted">en espera</span></div>
                @if($u->tiene('consulta.usar'))
                    <a href="{{ route('consulta.index') }}" class="btn btn-success btn-sm mt-2 stretched-link">Ir a Consulta</a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Acceso al horario de profesionales --}}
@if($u->tiene('horarios.ver'))
<div class="card border-primary border-2 mb-4 tarjeta-paso">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="card-title mb-1"><i class="bi bi-calendar3-week text-primary"></i> Horario de Profesionales</h5>
            <div class="text-muted small">{{ $profesionalesHoy }} profesional(es) atienden hoy.</div>
            @if($profesionalesPermiso > 0)
                <div class="text-danger small fw-semibold"><i class="bi bi-exclamation-circle"></i> {{ $profesionalesPermiso }} de permiso hoy.</div>
            @endif
        </div>
        <a href="{{ route('horarios.index') }}" class="btn btn-primary stretched-link">Ver horario</a>
    </div>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">Atendidos hoy</div><div class="fs-3">{{ $atendidosHoy }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">Pacientes registrados</div><div class="fs-3">{{ $totalPacientes }}</div></div></div></div>
    @if($u->rol === 'admin')
    <div class="col-12 col-md-6"><div class="card border-secondary h-100 tarjeta-paso"><div class="card-body d-flex justify-content-between align-items-center">
        <div><div class="fw-semibold"><i class="bi bi-shield-lock"></i> Usuarios y accesos</div>
        <div class="text-muted small">Decida qué puede ver y hacer cada persona.</div></div>
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary btn-sm stretched-link">Configurar</a></div></div></div>
    @endif
</div>

@if($u->tiene('turnos.ver'))
<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-calendar-check"></i> Turnos pendientes de hoy</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Hora</th><th>Paciente</th><th>Médico</th><th>Motivo</th></tr></thead>
            <tbody>
            @forelse($turnosHoy as $t)
                <tr>
                    <td>{{ substr($t->hora, 0, 5) }}</td>
                    <td>{{ $t->paciente->nombre_completo }}</td>
                    <td>{{ $t->medico->name }}</td>
                    <td>{{ $t->motivo ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-3">No hay turnos pendientes para hoy.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

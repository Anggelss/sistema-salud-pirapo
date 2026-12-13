@extends('layouts.app')
@section('titulo', 'Reportes')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Reporte de producción</h1>
    <button onclick="window.print()" class="btn btn-outline-secondary d-print-none"><i class="bi bi-printer"></i> Imprimir</button>
</div>

<form method="GET" action="{{ route('reportes.index') }}" class="row g-2 mb-4 d-print-none">
    <div class="col-md-3"><label class="form-label">Desde</label><input type="date" name="fecha_inicio" class="form-control" value="{{ $inicio }}"></div>
    <div class="col-md-3"><label class="form-label">Hasta</label><input type="date" name="fecha_fin" class="form-control" value="{{ $fin }}"></div>
    <div class="col-md-2"><label class="form-label">Sexo</label><select name="sexo" class="form-select"><option value="">Todos</option><option value="F" @selected(request("sexo") === "F")>Femenino</option><option value="M" @selected(request("sexo") === "M")>Masculino</option><option value="I" @selected(request("sexo") === "I")>Indeterminado</option></select></div>
    <div class="col-md-2"><label class="form-label">Tipo de atención</label><select name="tipo_atencion" class="form-select"><option value="">Todos</option>@foreach(\App\Models\Atencion::TIPOS as $tipo)<option value="{{ $tipo }}" @selected(request("tipo_atencion") === $tipo)>{{ $tipo }}</option>@endforeach</select></div>
    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Filtrar</button></div>
</form>

<p class="text-muted">Del {{ \Carbon\Carbon::parse($inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fin)->format('d/m/Y') }}</p>

{{-- Resúmenes --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">Atenciones</div><div class="fs-3">{{ $atenciones->count() }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">Finalizadas</div><div class="fs-3">{{ $porEstado['C'] ?? 0 }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">En preconsulta</div><div class="fs-3">{{ $porEstado['A'] ?? 0 }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">En consulta</div><div class="fs-3">{{ $porEstado['P'] ?? 0 }}</div></div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100"><div class="card-header fw-semibold">Por servicio</div>
            <ul class="list-group list-group-flush">
                @forelse($porServicio as $servicio => $cantidad)
                    <li class="list-group-item d-flex justify-content-between">{{ $servicio }} <span class="badge text-bg-primary">{{ $cantidad }}</span></li>
                @empty
                    <li class="list-group-item text-muted">Sin datos.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100"><div class="card-header fw-semibold">Diagnósticos más frecuentes</div>
            <ul class="list-group list-group-flush">
                @forelse($topDiagnosticos as $diagnostico => $cantidad)
                    <li class="list-group-item d-flex justify-content-between">{{ $diagnostico }} <span class="badge text-bg-success">{{ $cantidad }}</span></li>
                @empty
                    <li class="list-group-item text-muted">Sin datos.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Detalle --}}
<div class="card">
    <div class="card-header fw-semibold">Detalle de atenciones</div>
    <div class="table-responsive">
        <table class="table table-sm table-striped align-middle mb-0 small">
            <thead><tr><th>Fecha</th><th>Documento</th><th>Paciente</th><th>Edad</th><th>Sexo</th><th>Servicio</th><th>Signos (PA · Temp · Peso)</th><th>Diagnóstico</th><th>Médico</th><th>Estado</th></tr></thead>
            <tbody>
            @forelse($atenciones as $a)
                <tr>
                    <td>{{ $a->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $a->paciente->numero_documento }}</td>
                    <td>{{ $a->paciente->nombre_completo }}</td>
                    <td>{{ $a->paciente->edad }}</td>
                    <td>{{ $a->paciente->sexo }}</td>
                    <td>{{ $a->servicio }}</td>
                    <td>{{ $a->preconsulta->presion_arterial ?? '-' }} · {{ isset($a->preconsulta->temperatura) ? $a->preconsulta->temperatura . '°C' : '-' }} · {{ isset($a->preconsulta->peso) ? $a->preconsulta->peso . 'kg' : '-' }}</td>
                    <td>{{ $a->consulta ? ($a->consulta->codigo_cie10 . " - " . $a->consulta->nombre_diagnostico) : '—' }}</td>
                    <td>{{ $a->consulta->medico->name ?? '—' }}</td>
                    <td><span class="badge text-bg-{{ $a->color_estado }}">{{ $a->estado_texto }}</span></td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center text-muted py-4">No hay atenciones en ese rango de fechas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

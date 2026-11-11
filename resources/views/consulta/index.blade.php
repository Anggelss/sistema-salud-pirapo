@extends('layouts.app')
@section('titulo', 'Consulta')

@section('contenido')
<h1 class="h3 mb-1">3. Consulta médica</h1>
<p class="text-muted">Pacientes con signos vitales cargados, esperando ser atendidos.</p>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>N°</th><th>Paciente</th><th>Edad</th><th>Servicio</th><th>Motivo</th><th>Signos</th><th></th></tr></thead>
            <tbody>
            @forelse($atenciones as $a)
                <tr>
                    <td class="fw-bold">#{{ $a->id }}</td>
                    <td>{{ $a->paciente->nombre_completo }}</td>
                    <td>{{ $a->paciente->edad }}</td>
                    <td>{{ $a->servicio }} <span class="badge text-bg-{{ $a->tipo_atencion === 'Urgencia' ? 'danger' : 'secondary' }}">{{ $a->tipo_atencion }}</span></td>
                    <td>{{ $a->preconsulta->motivo_consulta ?? '—' }}</td>
                    <td class="small">PA {{ $a->preconsulta->presion_arterial ?? '—' }} · {{ $a->preconsulta->temperatura ?? '—' }} °C</td>
                    <td class="text-end">
                        <a href="{{ route('consulta.edit', $a) }}" class="btn btn-sm btn-success"><i class="bi bi-clipboard2-pulse"></i> Atender</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay pacientes esperando consulta.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

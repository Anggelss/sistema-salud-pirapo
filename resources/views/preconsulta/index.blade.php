@extends('layouts.app')
@section('titulo', 'Preconsulta')

@section('contenido')
<h1 class="h3 mb-1">2. Preconsulta</h1>
<p class="text-muted">Pacientes admitidos que esperan la toma de signos vitales.</p>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>N°</th><th>Llegada</th><th>Documento</th><th>Paciente</th><th>Servicio</th><th>Tipo</th><th></th></tr></thead>
            <tbody>
            @forelse($atenciones as $a)
                <tr>
                    <td class="fw-bold">#{{ $a->id }}</td>
                    <td>{{ $a->created_at->format('H:i') }}</td>
                    <td>{{ $a->paciente->numero_documento }}</td>
                    <td>{{ $a->paciente->nombre_completo }}</td>
                    <td>{{ $a->servicio }}</td>
                    <td><span class="badge text-bg-{{ $a->tipo_atencion === 'Urgencia' ? 'danger' : 'secondary' }}">{{ $a->tipo_atencion }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('preconsulta.edit', $a) }}" class="btn btn-sm btn-success"><i class="bi bi-heart-pulse"></i> Tomar signos vitales</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay pacientes esperando preconsulta.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('titulo', 'Preconsulta')
@section('contenido')
<h1 class="h3 mb-1">2. Preconsulta</h1><p class="text-muted">Pacientes admitidos que esperan la evaluación inicial y la toma de signos vitales.</p>
<form method="GET" class="row g-2 mb-3"><div class="col-md-5"><input name="buscar" class="form-control" placeholder="Buscar por documento o nombre" value="{{ request('buscar') }}"></div><div class="col-md-3"><select name="tipo_atencion" class="form-select"><option value="">Todos los tipos</option>@foreach(\App\Models\Atencion::TIPOS as $tipo)<option value="{{ $tipo }}" @selected(request('tipo_atencion') === $tipo)>{{ $tipo }}</option>@endforeach</select></div><div class="col-auto"><button class="btn btn-primary">Filtrar</button><a href="{{ route('preconsulta.index') }}" class="btn btn-outline-secondary">Limpiar</a></div></form>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Orden</th><th>Hora</th><th>Documento</th><th>Paciente</th><th>Servicio</th><th>Tipo</th><th>Motivo</th><th></th></tr></thead><tbody>
@forelse($atenciones as $a)<tr><td class="fw-bold">#{{ $a->orden ?: $a->id }}</td><td>{{ $a->created_at->format('H:i') }}</td><td>{{ $a->paciente->numero_documento }}</td><td>{{ $a->paciente->nombre_completo }}</td><td>{{ $a->servicio }}</td><td><span class="badge text-bg-{{ $a->tipo_atencion === 'Urgencia' ? 'danger' : 'secondary' }}">{{ $a->tipo_atencion }}</span>@if($a->rac)<div class="small text-danger">{{ $a->rac }}</div>@endif</td><td>{{ $a->motivo ?? '—' }}</td><td class="text-end"><a href="{{ route('preconsulta.edit', $a) }}" class="btn btn-sm btn-success">Evaluar paciente</a></td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">No hay pacientes esperando preconsulta.</td></tr>@endforelse
</tbody></table></div></div>
@endsection

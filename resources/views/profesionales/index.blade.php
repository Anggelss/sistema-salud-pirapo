@extends('layouts.app')
@section('titulo', 'Profesionales')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Profesionales</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('horarios.index') }}" class="btn btn-outline-secondary">Ver horario de hoy</a>
        <a href="{{ route('profesionales.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo profesional</a>
    </div>
</div>

<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Registro</th><th>Profesional</th><th>Servicio</th><th>Consultorio</th><th>Horario</th><th>Días</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($profesionales as $p)
            <tr>
                <td>{{ $p->numero_registro }}</td>
                <td>{{ $p->user->name }}<div class="small text-muted">Cédula {{ $p->user->cedula }}</div>
                    @if($p->permiso_hoy)<div class="small text-danger">{{ $p->permiso_hoy->mensaje }}</div>@endif</td>
                <td>{{ $p->servicio }}</td>
                <td>{{ $p->consultorio ?? '—' }}</td>
                <td>{{ substr($p->hora_inicio, 0, 5) }} – {{ substr($p->hora_fin, 0, 5) }} <span class="badge text-bg-secondary">{{ $p->turno }}</span></td>
                <td class="small">{{ $p->dias_texto }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('profesionales.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Editar / Permisos</a>
                    <form action="{{ route('profesionales.destroy', $p) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Eliminar al profesional y su usuario?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Todavía no hay profesionales.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection

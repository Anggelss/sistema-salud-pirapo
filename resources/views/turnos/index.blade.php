@extends('layouts.app')
@section('titulo', 'Turnos')

@section('contenido')
@php $u = auth()->user(); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Turnos</h1>
    @if($u->tiene('turnos.gestionar'))
        <a href="{{ route('turnos.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus"></i> Nuevo turno</a>
    @endif
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-3"><input type="date" name="fecha" value="{{ request('fecha') }}" class="form-control"></div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Filtrar por fecha</button>
        <a href="{{ route('turnos.index') }}" class="btn btn-link">Ver todos</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Fecha</th><th>Hora</th><th>Paciente</th><th>Médico</th><th>Motivo</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse($turnos as $t)
                <tr>
                    <td>{{ $t->fecha->format('d/m/Y') }}</td>
                    <td>{{ substr($t->hora, 0, 5) }}</td>
                    <td>{{ $t->paciente->nombre_completo }}</td>
                    <td>{{ $t->medico->name }}</td>
                    <td>{{ $t->motivo ?? '—' }}</td>
                    <td><span class="badge text-bg-{{ $t->color_estado }}">{{ ucfirst($t->estado) }}</span></td>
                    <td class="text-end">
                        @if($t->estado === 'pendiente' && $u->tiene('turnos.gestionar'))
                            <form action="{{ route('turnos.cancelar', $t) }}" method="POST" onsubmit="return confirm('¿Cancelar este turno?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay turnos.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $turnos->links('pagination::bootstrap-5') }}</div>
@endsection

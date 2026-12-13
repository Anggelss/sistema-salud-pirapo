@extends('layouts.app')
@section('titulo', 'Pacientes')

@section('contenido')
@php $u = auth()->user(); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pacientes</h1>
    @if($u->tiene('pacientes.editar'))
        <a href="{{ route('pacientes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo paciente</a>
    @endif
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por documento, nombre o apellido">
    </div>
    <div class="col-md-3">
        <select name="estado" class="form-select" onchange="this.form.submit()">
            <option value="activos" @selected($estado === 'activos')>Pacientes activos</option>
            <option value="baja" @selected($estado === 'baja')>Dados de baja</option>
            <option value="todos" @selected($estado === 'todos')>Todos</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Documento</th><th>Paciente</th><th>Edad</th><th>Sexo</th><th>Teléfono</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            @forelse($pacientes as $p)
                <tr class="{{ $p->de_baja ? 'table-secondary' : '' }}">
                    <td>{{ $p->numero_documento }}</td>
                    <td>{{ $p->nombre_completo }} @if($p->de_baja)<span class="badge text-bg-dark">Baja</span>@endif</td>
                    <td>{{ $p->edad }} años</td>
                    <td>{{ $p->sexo }}</td>
                    <td>{{ $p->telefono ?? '—' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pacientes.show', $p) }}" class="btn btn-sm btn-outline-primary">Ficha</a>
                        @if($u->tiene('admision.usar') && $p->activo)
                            <a href="{{ route('admision.editar', $p) }}" class="btn btn-sm btn-outline-success">Admitir</a>
                        @endif
                        @if($u->tiene('pacientes.editar'))
                            <a href="{{ route('pacientes.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        @endif
                        @if($u->tiene('pacientes.eliminar'))
                            @if($p->activo)
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalBaja"
                                        data-url="{{ route('pacientes.baja', $p) }}" data-nombre="{{ $p->nombre_completo }}">Dar de baja</button>
                            @else
                                <form action="{{ route('pacientes.reactivar', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Reactivar a este paciente?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success">Reactivar</button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron pacientes.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $pacientes->links('pagination::bootstrap-5') }}</div>

@include('pacientes._modal_baja')
@endsection

@push('scripts')
<script>
    // La ventana de baja se reutiliza: al abrirla se le indica a qué paciente corresponde
    document.getElementById('modalBaja')?.addEventListener('show.bs.modal', e => {
        document.getElementById('form-baja').action = e.relatedTarget.dataset.url;
        document.getElementById('baja-paciente').textContent = e.relatedTarget.dataset.nombre;
    });
</script>
@endpush

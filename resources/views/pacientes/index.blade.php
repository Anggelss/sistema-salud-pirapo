@extends('layouts.app')
@section('titulo', 'Pacientes')

@section('contenido')
@php $u = auth()->user(); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pacientes</h1>
    @if($u->puede('admision'))
        <a href="{{ route('pacientes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo paciente</a>
    @endif
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-6">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por documento, nombre o apellido">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Documento</th><th>Paciente</th><th>Edad</th><th>Sexo</th><th>Teléfono</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            @forelse($pacientes as $p)
                <tr>
                    <td>{{ $p->numero_documento }}</td>
                    <td>{{ $p->nombre_completo }}</td>
                    <td>{{ $p->edad }} años</td>
                    <td>{{ $p->sexo }}</td>
                    <td>{{ $p->telefono ?? '—' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pacientes.show', $p) }}" class="btn btn-sm btn-outline-primary">Ficha</a>
                        @if($u->puede('admision'))
                            <a href="{{ route('admision.index', ['documento' => $p->numero_documento]) }}" class="btn btn-sm btn-outline-success">Admitir</a>
                            <a href="{{ route('pacientes.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        @endif
                        @if($u->rol === 'admin')
                            <form action="{{ route('pacientes.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar al paciente y todo su historial?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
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
@endsection

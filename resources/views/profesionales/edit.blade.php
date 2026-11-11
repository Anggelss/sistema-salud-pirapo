@extends('layouts.app')
@section('titulo', 'Editar profesional')

@section('contenido')
<h1 class="h3 mb-3">Editar profesional</h1>

<div class="card mb-4"><div class="card-body">
    <form method="POST" action="{{ route('profesionales.update', $profesional) }}">
        @method('PUT')
        @include('profesionales._form', ['profesional' => $profesional])
    </form>
</div></div>

{{-- PERMISOS: mientras dura un permiso, Admisión no puede admitir pacientes con este profesional --}}
<div class="card">
    <div class="card-header fw-semibold text-danger"><i class="bi bi-person-x"></i> Permisos (no admite pacientes)</div>
    <div class="card-body">
        <form method="POST" action="{{ route('profesionales.permisos.store', $profesional) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-3"><label class="form-label">Desde *</label>
                <input type="datetime-local" name="desde" class="form-control" value="{{ old('desde') }}" required></div>
            <div class="col-md-3"><label class="form-label">Hasta *</label>
                <input type="datetime-local" name="hasta" class="form-control" value="{{ old('hasta') }}" required></div>
            <div class="col-md-4"><label class="form-label">Motivo</label>
                <input name="motivo" class="form-control" maxlength="255" value="{{ old('motivo') }}"></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-danger w-100">Agregar permiso</button></div>
        </form>

        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Desde</th><th>Hasta</th><th>Motivo</th><th></th></tr></thead>
            <tbody>
            @forelse($profesional->permisos as $permiso)
                <tr>
                    <td>{{ $permiso->desde->format('d/m/Y H:i') }}</td>
                    <td>{{ $permiso->hasta->format('d/m/Y H:i') }}</td>
                    <td>{{ $permiso->motivo ?? '—' }}</td>
                    <td class="text-end">
                        <form action="{{ route('permisos.destroy', $permiso) }}" method="POST" onsubmit="return confirm('¿Eliminar este permiso?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Quitar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Sin permisos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('titulo', 'Usuarios y accesos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h1 class="h3 mb-0"><i class="bi bi-shield-lock"></i> Usuarios y accesos</h1>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Nuevo usuario</a>
</div>
<p class="text-muted">Elija qué puede ver y hacer cada persona. Con <b>Configurar</b> activa o desactiva cada acceso con un interruptor.</p>

<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Cédula</th><th>Rol</th><th>Accesos</th><th>Estado</th><th class="text-end"></th></tr></thead>
        <tbody>
        @foreach($usuarios as $u)
            <tr>
                <td>{{ $u->name }} @if($u->id === auth()->id())<span class="badge text-bg-info">Usted</span>@endif</td>
                <td>{{ $u->cedula }}</td>
                <td>{{ $u->rol_texto }}</td>
                <td>
                    @if($u->rol === 'admin')
                        <span class="badge text-bg-dark">Acceso total</span>
                    @elseif(is_array($u->accesos))
                        <span class="badge text-bg-warning">Personalizado</span>
                        <span class="small text-muted">{{ count($u->accesosEfectivos()) }} de {{ $total }}</span>
                    @else
                        <span class="badge text-bg-secondary">Estándar del rol</span>
                        <span class="small text-muted">{{ count($u->accesosEfectivos()) }} de {{ $total }}</span>
                    @endif
                </td>
                <td><span class="badge text-bg-{{ $u->activo ? 'success' : 'danger' }}">{{ $u->activo ? 'Activo' : 'Desactivado' }}</span></td>
                <td class="text-end"><a href="{{ route('usuarios.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-toggles"></i> Configurar</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>
@endsection

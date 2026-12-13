@extends('layouts.app')
@section('titulo', 'Nuevo usuario')

@section('contenido')
<h1 class="h3 mb-3">Nuevo usuario</h1>

<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre completo *</label>
                <input name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cédula (para ingresar) *</label>
                <input name="cedula" class="form-control" value="{{ old('cedula') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Contraseña *</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Rol (punto de partida) *</label>
                <select name="rol" class="form-select" required>
                    @foreach(\App\Models\User::ROLES as $clave => $texto)
                        <option value="{{ $clave }}" @selected(old('rol', 'admision') === $clave)>{{ $texto }}</option>
                    @endforeach
                </select>
                <div class="form-text">El rol define los accesos iniciales. Luego los puede ajustar uno por uno.</div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Crear y configurar accesos</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div></div>
@endsection

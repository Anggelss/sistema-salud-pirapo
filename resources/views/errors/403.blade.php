@extends('layouts.app')
@section('titulo', 'Sin permiso')

@section('contenido')
<div class="text-center py-5">
    <i class="bi bi-shield-lock display-3 text-danger"></i>
    <h1 class="h4 mt-3">No tiene acceso a esta sección</h1>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Consulte con el administrador si necesita este permiso.' }}</p>
</div>
@endsection

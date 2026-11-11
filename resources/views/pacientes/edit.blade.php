@extends('layouts.app')
@section('titulo', 'Editar paciente')

@section('contenido')
<h1 class="h3 mb-3">Editar paciente</h1>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('pacientes.update', $paciente) }}">
        @method('PUT')
        @include('pacientes._form')
    </form>
</div></div>
@endsection

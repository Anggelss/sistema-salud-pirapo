@extends('layouts.app')
@section('titulo', 'Nuevo paciente')

@section('contenido')
<h1 class="h3 mb-3">Registrar paciente</h1>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('pacientes.store') }}">
        @include('pacientes._form')
    </form>
</div></div>
@endsection

@extends('layouts.app')
@section('titulo', 'Nuevo profesional')

@section('contenido')
<h1 class="h3 mb-3">Nuevo profesional</h1>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('profesionales.store') }}">
        @include('profesionales._form')
    </form>
</div></div>
@endsection

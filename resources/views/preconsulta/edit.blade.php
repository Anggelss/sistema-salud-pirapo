@extends('layouts.app')
@section('titulo', 'Signos vitales')

@section('contenido')
@php $pre = $atencion->preconsulta; @endphp

<h1 class="h3 mb-1">Signos vitales</h1>
<p class="text-muted">
    Paciente: <b>{{ $atencion->paciente->nombre_completo }}</b> · {{ $atencion->paciente->edad }} años · Doc. {{ $atencion->paciente->numero_documento }}
    @if($atencion->motivo)<br>Motivo de admisión: {{ $atencion->motivo }}@endif
</p>

<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('preconsulta.update', $atencion) }}">
        @csrf @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <label class="form-label">Temperatura (°C)</label>
                <input type="number" step="0.1" name="temperatura" class="form-control" placeholder="36.5" value="{{ old('temperatura', $pre->temperatura ?? '') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Presión arterial</label>
                <input name="presion_arterial" class="form-control" placeholder="120/80" value="{{ old('presion_arterial', $pre->presion_arterial ?? '') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Peso (kg)</label>
                <input type="number" step="0.1" name="peso" class="form-control" value="{{ old('peso', $pre->peso ?? '') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Talla (cm)</label>
                <input type="number" name="talla" class="form-control" value="{{ old('talla', $pre->talla ?? '') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Saturación O₂ (%)</label>
                <input type="number" name="saturacion_oxigeno" class="form-control" value="{{ old('saturacion_oxigeno', $pre->saturacion_oxigeno ?? '') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Motivo de consulta *</label>
                <input name="motivo_consulta" class="form-control" maxlength="255" required
                       placeholder="Ej.: fiebre y dolor de cabeza"
                       value="{{ old('motivo_consulta', $pre->motivo_consulta ?? $atencion->motivo) }}">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-success">Guardar y enviar a Consulta</button>
            <a href="{{ route('preconsulta.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div></div>
@endsection

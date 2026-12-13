@extends('layouts.app')
@section('titulo', 'Atender paciente')

@section('contenido')
@php $pre = $atencion->preconsulta; @endphp

<h1 class="h3 mb-3">Consulta médica</h1>

{{-- Resumen para el médico: datos del paciente y signos vitales --}}
<div class="card mb-3">
    <div class="card-header fw-semibold">Paciente y signos vitales</div>
    <div class="card-body">
        <div class="row g-3 small">
            <div class="col-md-4"><div class="text-muted">Paciente</div><b>{{ $atencion->paciente->nombre_completo }}</b></div>
            <div class="col-md-2"><div class="text-muted">Edad / Sexo</div><b>{{ $atencion->paciente->edad }} años · {{ $atencion->paciente->sexo }}</b></div>
            <div class="col-md-2"><div class="text-muted">Presión</div><b>{{ $pre->presion_arterial ?? '—' }}</b></div>
            <div class="col-md-2"><div class="text-muted">Temperatura</div><b>{{ $pre->temperatura ?? '—' }} °C</b></div>
            <div class="col-md-2"><div class="text-muted">Sat. O₂</div><b>{{ $pre->saturacion_oxigeno ?? '—' }} %</b></div>
            <div class="col-md-2"><div class="text-muted">Peso / Talla</div><b>{{ $pre->peso ?? '—' }} kg / {{ $pre->talla ?? '—' }} cm</b></div>
            <div class="col-md-2"><div class="text-muted">IMC</div><b>{{ $pre?->imc ?? '—' }}</b></div>
            <div class="col-md-8"><div class="text-muted">Motivo de consulta</div><b>{{ $pre->motivo_consulta ?? $atencion->motivo ?? '—' }}</b></div>
        </div>
    </div>
</div>

<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('consulta.update', $atencion) }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Anamnesis / evaluación</label>
            <textarea name="anamnesis" rows="3" class="form-control" placeholder="Síntomas, antecedentes personales y familiares, examen físico…">{{ old('anamnesis') }}</textarea>
        </div>

        <h6 class="text-primary border-bottom pb-1">Diagnóstico (CIE-10)</h6>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Código y nombre *</label>
                <input name="codigo_cie10" list="lista-cie10" class="form-control" maxlength="30" required placeholder="Código CIE-10, por ejemplo J06.9" value="{{ old('codigo_cie10') }}">
                <label class="form-label mt-2">Nombre del diagnóstico *</label>
                <input name="nombre_diagnostico" class="form-control" maxlength="180" required placeholder="Descripción del diagnóstico" value="{{ old('nombre_diagnostico') }}">
                <datalist id="lista-cie10">
                    <option value="A09 - Diarrea y gastroenteritis de presunto origen infeccioso">
                    <option value="A90 - Dengue clásico">
                    <option value="B34.9 - Infección viral, no especificada">
                    <option value="E11 - Diabetes mellitus tipo 2">
                    <option value="I10 - Hipertensión esencial (primaria)">
                    <option value="J00 - Rinofaringitis aguda (resfriado común)">
                    <option value="J06.9 - Infección aguda de vías respiratorias superiores">
                    <option value="J45 - Asma">
                    <option value="K29.7 - Gastritis, no especificada">
                    <option value="M54.5 - Lumbago (dolor lumbar)">
                    <option value="N39.0 - Infección de vías urinarias">
                    <option value="R50.9 - Fiebre, no especificada">
                    <option value="R51 - Cefalea">
                    <option value="Z00.0 - Examen médico general">
                    <option value="Z34 - Supervisión de embarazo normal">
                </datalist>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo *</label>
                <select name="tipo_diagnostico" class="form-select" required>
                    @foreach(\App\Models\Consulta::TIPOS_DIAGNOSTICO as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('tipo_diagnostico') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Destino del paciente *</label>
                <select name="destino_paciente" class="form-select" required>
                    @foreach(\App\Models\Consulta::DESTINOS as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('destino_paciente') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Observación del diagnóstico</label>
                <input name="observacion" class="form-control" value="{{ old('observacion') }}">
            </div>
        </div>

        <h6 class="text-primary border-bottom pb-1">Tratamiento</h6>
        <div class="mb-4">
            <label class="form-label">Indicaciones y medicación</label>
            <textarea name="indicaciones" rows="3" class="form-control" placeholder="Receta, dosis y recomendaciones…">{{ old('indicaciones') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Finalizar consulta</button>
            <a href="{{ route('consulta.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div></div>
@endsection

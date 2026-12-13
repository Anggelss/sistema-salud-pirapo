@extends('layouts.app')
@section('titulo', 'Preconsulta y signos vitales')
@section('contenido')
@php $pre = $atencion->preconsulta; @endphp
<h1 class="h3 mb-1">Preconsulta</h1>
<p class="text-muted">Paciente: <strong>{{ $atencion->paciente->nombre_completo }}</strong> · {{ $atencion->paciente->edad }} años · Documento: {{ $atencion->paciente->numero_documento }}<br>Servicio: {{ $atencion->servicio }} · Tipo: {{ $atencion->tipo_atencion }} · Orden: #{{ $atencion->orden }}</p>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('preconsulta.update', $atencion) }}">@csrf @method('PUT')
<h6 class="text-primary border-bottom pb-2">Motivo y datos generales</h6>
<div class="row g-3 mb-4">
<div class="col-md-8"><label class="form-label">Motivo de preconsulta</label><input name="motivo_consulta" class="form-control" maxlength="255" value="{{ old('motivo_consulta', $pre->motivo_consulta ?? $atencion->motivo) }}"></div>
@if($atencion->paciente->sexo === 'F' && $atencion->paciente->edad >= 8 && $atencion->paciente->edad <= 59)
<div class="col-md-2"><label class="form-label">¿Embarazada?</label><select name="embarazada" class="form-select"><option value="">Sin dato</option><option value="Sí" @selected(old('embarazada', $pre->embarazada ?? '') === 'Sí')>Sí</option><option value="No" @selected(old('embarazada', $pre->embarazada ?? '') === 'No')>No</option></select></div>
<div class="col-md-2"><label class="form-label">Semanas gestación</label><input type="number" min="1" max="45" name="semanas_gestacion" class="form-control" value="{{ old('semanas_gestacion', $pre->semanas_gestacion ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Fecha última menstruación (FUM)</label><input type="date" name="fum" class="form-control" value="{{ old('fum', $pre?->fum?->format('Y-m-d')) }}"></div>
@endif
</div>
<h6 class="text-primary border-bottom pb-2">Signos vitales y medidas antropométricas</h6>
<div class="row g-3 mb-4">
@foreach([['temperatura','Temperatura (°C)','number','0.1'],['presion_arterial','Presión arterial (ej. 120/80)','text',null],['frecuencia_respiratoria','Frecuencia respiratoria (rpm)','number','1'],['pulso','Pulso (lpm)','number','1'],['saturacion_oxigeno','Saturación O₂ (%)','number','1'],['peso','Peso (kg)','number','0.01'],['talla','Talla (cm)','number','0.1'],['circunferencia_abdominal','Circunferencia abdominal (cm)','number','0.1']] as [$campo,$etiqueta,$tipo,$step])
<div class="col-6 col-md-3"><label class="form-label">{{ $etiqueta }}</label><input type="{{ $tipo }}" @if($step) step="{{ $step }}" @endif name="{{ $campo }}" class="form-control" value="{{ old($campo, $pre->$campo ?? '') }}"></div>
@endforeach
<div class="col-6 col-md-3"><label class="form-label">IMC calculado</label><input class="form-control" value="{{ $pre?->imc ?? 'Se calculará al guardar' }}" disabled></div>
</div>
<div class="d-flex gap-2"><button class="btn btn-success">Guardar preconsulta y enviar a Consulta</button><a href="{{ route('preconsulta.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form></div></div>
@endsection

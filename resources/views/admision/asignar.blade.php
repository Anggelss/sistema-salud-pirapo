@extends('layouts.app')
@section('titulo', 'Asignar profesional')

@section('contenido')
@php
    $urgencia = $visita['tipo_atencion'] === 'Urgencia';
    $grupos = $urgencia ? ['Guardia'] : ['Mañana', 'Tarde', 'Noche'];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Asignar profesional</h1>
    <a href="{{ route('admision.index') }}" class="btn btn-outline-secondary">Volver a la búsqueda</a>
</div>

<div class="alert alert-success py-2"><i class="bi bi-check-circle"></i> {{ session('success') ?? 'Datos del paciente guardados.' }}</div>

<div class="card mb-4"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-5"><b>Paciente:</b> {{ $paciente->nombre_completo }}</div>
        <div class="col-md-3"><b>Identificación:</b> {{ $paciente->numero_documento }}</div>
        <div class="col-md-2"><b>Edad:</b> {{ $paciente->edad }} años</div>
        <div class="col-md-2"><b>Tipo de atención:</b> <span class="badge text-bg-{{ $urgencia ? 'danger' : 'secondary' }}">{{ $visita['tipo_atencion'] }}</span></div>
    </div>
</div></div>

<p class="text-muted">
    @if($urgencia) Por ser <b>Urgencia</b>, se muestra la grilla de <b>Guardia</b>.
    @else Se muestran los profesionales que atienden hoy en turno <b>Mañana, Tarde o Noche</b>. @endif
    Elija uno y haga clic en <b>Confirmar</b>.
</p>

<form method="POST" action="{{ route('admision.confirmar', $paciente) }}">
    @csrf
    @foreach($grupos as $grupo)
        @php $lista = $profesionales[$grupo] ?? collect(); @endphp
        @if($urgencia || $lista->isNotEmpty() || $grupo !== 'Noche')
            <h2 class="h6 fw-bold border-bottom pb-1 mt-4">{{ $grupo === 'Guardia' ? 'Guardia' : 'Turno ' . $grupo }}</h2>
            <div class="card mb-3"><div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr>
                        <th style="width:60px"></th><th>Cantidad de pacientes</th><th>Nombre del profesional</th>
                        <th>Horario</th><th>Consultorio</th><th>Servicio</th>
                    </tr></thead>
                    <tbody>
                    @forelse($lista as $p)
                        @php $permiso = $p->permiso_hoy; $bloqueado = (bool) $p->permisoActual(); @endphp
                        <tr class="{{ $bloqueado ? 'table-secondary' : '' }}">
                            <td class="text-center">
                                <input type="radio" class="form-check-input" name="medico_id" value="{{ $p->user_id }}"
                                       id="prof{{ $p->user_id }}" {{ $bloqueado ? 'disabled' : '' }} @checked((string) $preseleccion === (string) $p->user_id)>
                            </td>
                            <td class="text-center">{{ $admitidos[$p->user_id] ?? 0 }}</td>
                            <td><label for="prof{{ $p->user_id }}">{{ mb_strtoupper($p->user->name) }}</label>
                                @if($permiso)<div class="text-danger">{{ $permiso->mensaje }}</div>@endif</td>
                            <td>{{ substr($p->hora_inicio, 0, 5) }} a {{ substr($p->hora_fin, 0, 5) }}</td>
                            <td class="text-center">{{ $p->consultorio ?? '—' }}</td>
                            <td>{{ mb_strtoupper($p->servicio) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No hay profesionales habilitados hoy en este turno.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div></div>
        @endif
    @endforeach

    @if($turno)
        <p class="small text-muted"><i class="bi bi-calendar-check"></i> Este paciente tenía un turno hoy a las {{ substr($turno->hora, 0, 5) }}; ya se eligió su profesional.</p>
    @endif

    <button class="btn btn-success btn-lg"><i class="bi bi-check-circle"></i> Confirmar</button>
</form>
@endsection

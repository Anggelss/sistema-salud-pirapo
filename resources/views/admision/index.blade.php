@extends('layouts.app')
@section('titulo', 'Admisión')

@section('contenido')
<h1 class="h3 mb-1">1. Admisión</h1>
<p class="text-muted">Busque al paciente por su número de documento y regístrelo para que pase a Preconsulta.</p>

{{-- BUSCADOR --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admision.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="documento" value="{{ request('documento') }}" class="form-control form-control-lg"
                       placeholder="Número de documento del paciente" required autofocus>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-lg"><i class="bi bi-search"></i> Buscar</button></div>
        </form>
    </div>
</div>

{{-- RESULTADO DE LA BÚSQUEDA --}}
@if($buscado && !$paciente)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <span>No hay ningún paciente con el documento <b>{{ request('documento') }}</b>.</span>
        <a href="{{ route('pacientes.create', ['documento' => request('documento')]) }}" class="btn btn-warning btn-sm">Registrar paciente nuevo</a>
    </div>
@endif

@if($paciente)
    <div class="card border-success mb-4">
        <div class="card-header bg-success text-white fw-semibold">Paciente encontrado</div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-5"><b>{{ $paciente->nombre_completo }}</b></div>
                <div class="col-md-3">Doc.: {{ $paciente->numero_documento }}</div>
                <div class="col-md-2">{{ $paciente->edad }} años</div>
                <div class="col-md-2"><a href="{{ route('pacientes.show', $paciente) }}">Ver ficha</a></div>
            </div>

            <form method="POST" action="{{ route('admision.store') }}" class="row g-3">
                @csrf
                <input type="hidden" name="paciente_id" value="{{ $paciente->id }}">

                <div class="col-md-12">
                    <label class="form-label">Profesional que lo atenderá</label>
                    <select name="medico_id" id="medico_id" class="form-select">
                        <option value="">— Sin asignar —</option>
                        @foreach($profesionales as $pr)
                            @php $permiso = $pr->permiso_hoy; @endphp
                            <option value="{{ $pr->user_id }}" data-servicio="{{ $pr->servicio }}" @selected(old('medico_id') == $pr->user_id)>
                                {{ $pr->user->name }} — {{ $pr->servicio }} (Cons. {{ $pr->consultorio ?? '—' }}, {{ substr($pr->hora_inicio, 0, 5) }}–{{ substr($pr->hora_fin, 0, 5) }})@if($permiso) · DE PERMISO @endif
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Solo aparecen los profesionales que atienden hoy. Si uno está de permiso, el sistema no deja admitir con él.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Servicio *</label>
                    <select name="servicio" class="form-select" required>
                        @foreach(\App\Models\Atencion::SERVICIOS as $s)
                            <option @selected(old('servicio') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipo de atención *</label>
                    <select name="tipo_atencion" class="form-select" required>
                        @foreach(\App\Models\Atencion::TIPOS as $t)
                            <option @selected(old('tipo_atencion') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Motivo (por qué viene hoy)</label>
                    <input name="motivo" class="form-control" maxlength="255" value="{{ old('motivo') }}">
                </div>
                <div class="col-12">
                    <button class="btn btn-success"><i class="bi bi-check-circle"></i> Admitir y enviar a Preconsulta</button>
                </div>
            </form>
        </div>
    </div>
@endif

<div class="row g-4">
    {{-- TURNOS DE HOY: se admiten con un clic --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-semibold"><i class="bi bi-calendar-check"></i> Turnos de hoy</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead><tr><th>Hora</th><th>Paciente</th><th>Médico</th><th></th></tr></thead>
                    <tbody>
                    @forelse($turnosHoy as $t)
                        <tr>
                            <td>{{ substr($t->hora, 0, 5) }}</td>
                            <td>{{ $t->paciente->nombre_completo }}</td>
                            <td>{{ $t->medico->name }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admision.store') }}">
                                    @csrf
                                    <input type="hidden" name="paciente_id" value="{{ $t->paciente_id }}">
                                    <input type="hidden" name="turno_id" value="{{ $t->id }}">
                                    <input type="hidden" name="medico_id" value="{{ $t->medico_id }}">
                                    <input type="hidden" name="servicio" value="Medicina General">
                                    <input type="hidden" name="tipo_atencion" value="Externa">
                                    <input type="hidden" name="motivo" value="{{ $t->motivo }}">
                                    <button class="btn btn-sm btn-success">Admitir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No hay turnos pendientes hoy.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ADMITIDOS HOY --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-semibold"><i class="bi bi-people"></i> Admitidos hoy</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead><tr><th>Hora</th><th>Paciente</th><th>Estado</th></tr></thead>
                    <tbody>
                    @forelse($admitidosHoy as $a)
                        <tr>
                            <td>{{ $a->created_at->format('H:i') }}</td>
                            <td>{{ $a->paciente->nombre_completo }}</td>
                            <td><span class="badge text-bg-{{ $a->color_estado }}">{{ $a->estado_texto }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Todavía no hay admisiones hoy.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Al elegir un profesional, el servicio se completa solo con el servicio de ese profesional.
    const selProf = document.getElementById('medico_id');
    if (selProf) {
        selProf.addEventListener('change', () => {
            const servicio = selProf.selectedOptions[0]?.dataset.servicio;
            const selServicio = document.querySelector('select[name="servicio"]');
            if (servicio && selServicio) selServicio.value = servicio;
        });
    }
</script>
@endpush

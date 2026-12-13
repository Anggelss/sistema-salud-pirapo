@extends('layouts.app')
@section('titulo', 'Admisión')

@section('contenido')
@php $d = $resultado['datos'] ?? []; @endphp

<h1 class="h3 mb-1">1. Admisión</h1>
<p class="text-muted">Elija cómo se identifica el paciente y busque. El formulario que se abre depende de esa elección.</p>

{{-- BUSCAR --}}
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="bi bi-search"></i> Buscar paciente</div>
    <div class="card-body">
        <form method="GET" action="{{ route('admision.buscar') }}" id="form-buscar">
            <div class="btn-group w-100 mb-3" role="group">
                <input type="radio" class="btn-check" name="tipo_documento" id="td1" value="1" @checked(old('tipo_documento', $d['tipo_documento'] ?? request('tipo_documento', '1')) === '1')>
                <label class="btn btn-outline-primary" for="td1"><i class="bi bi-person-vcard"></i> 1. Cédula de identidad</label>

                <input type="radio" class="btn-check" name="tipo_documento" id="td2" value="2" @checked(old('tipo_documento', $d['tipo_documento'] ?? request('tipo_documento')) === '2')>
                <label class="btn btn-outline-primary" for="td2"><i class="bi bi-globe2"></i> 2. Pasaporte / Extranjero</label>

                <input type="radio" class="btn-check" name="tipo_documento" id="td3" value="3" @checked(old('tipo_documento', $d['tipo_documento'] ?? request('tipo_documento')) === '3')>
                <label class="btn btn-outline-primary" for="td3"><i class="bi bi-person-dash"></i> 3. No tiene documento</label>
            </div>

            {{-- Opciones 1 y 2: solo el número --}}
            <div id="panel-doc" class="row g-2">
                <div class="col-md-6">
                    <label class="form-label" id="lbl-doc">Número de cédula</label>
                    <input type="text" name="numero_documento" id="numero_documento" class="form-control form-control-lg"
                           value="{{ old('numero_documento', ($d['tipo_documento'] ?? '') === '3' ? '' : request('numero_documento')) }}" autofocus>
                </div>
            </div>

            {{-- Opción 3: código provisorio --}}
            <div id="panel-sin" class="d-none">
                <div class="alert alert-info py-2 small mb-3">
                    El sistema genera un <b>código provisorio</b>. Si se conocen los datos, se forma con las <b>iniciales</b>, la
                    <b>fecha de nacimiento</b> y el <b>código del establecimiento</b> (ej. <code>MP01012026_{{ config('his.establecimiento.codigo') }}</code>).
                </div>
                <div class="form-check form-switch fs-5 mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" name="desconocido" value="1" id="desconocido" @checked(old('desconocido', $d['desconocido'] ?? 0))>
                    <label class="form-check-label fs-6 fw-semibold" for="desconocido">Paciente desconocido (no se conocen sus datos)</label>
                </div>

                <div id="sin-conocido" class="row g-3">
                    <div class="col-md-3"><label class="form-label">Primer nombre *</label>
                        <input name="primer_nombre" class="form-control" value="{{ old('primer_nombre', $d['primer_nombre'] ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Segundo nombre</label>
                        <input name="segundo_nombre" class="form-control" value="{{ old('segundo_nombre', $d['segundo_nombre'] ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Primer apellido *</label>
                        <input name="primer_apellido" class="form-control" value="{{ old('primer_apellido', $d['primer_apellido'] ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Segundo apellido</label>
                        <input name="segundo_apellido" class="form-control" value="{{ old('segundo_apellido', $d['segundo_apellido'] ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Fecha de nacimiento *</label>
                        <input type="date" name="fecha_nacimiento" max="{{ today()->toDateString() }}" class="form-control"
                               value="{{ old('fecha_nacimiento', $d['fecha_nacimiento'] ?? '') }}"></div>
                </div>

                <div id="sin-desconocido" class="row g-3 d-none">
                    <div class="col-md-4"><label class="form-label">Año de nacimiento (o aproximado) *</label>
                        <input type="number" name="anio_nacimiento" min="1900" max="{{ now()->year }}" class="form-control"
                               placeholder="Ej.: 1985" value="{{ old('anio_nacimiento', $d['anio_nacimiento'] ?? '') }}"></div>
                    <div class="col-md-8 d-flex align-items-end"><div class="small text-muted">
                        El nombre y apellido serán <b>PACIENTE DESCONOCIDO</b>. El código se forma con <b>PP</b>, el día y mes de hoy, el año de nacimiento y el código del establecimiento (ej. <code>PP12021985_{{ config('his.establecimiento.codigo') }}</code>).</div></div>
                </div>
            </div>

            <div class="mt-3"><button class="btn btn-primary btn-lg"><i class="bi bi-search"></i> Buscar</button></div>
        </form>

        {{-- Resultado para "No tiene documento" --}}
        @if($resultado)
            <hr>
            <div class="alert {{ $resultado['paciente'] ? 'alert-success' : 'alert-warning' }} d-flex flex-wrap justify-content-between align-items-center gap-2 mb-0">
                <div>
                    Código generado: <b class="fs-5">{{ $resultado['codigo'] }}</b><br>
                    @if($resultado['paciente'])
                        Este código <b>ya existe</b> ({{ $resultado['paciente']->nombre_completo }}). Si corresponde al paciente, haga clic en <b>Editar</b>.
                    @else
                        Este código <b>no existe</b>. Haga clic en <b>Agregar</b> para cargar los datos del paciente.
                    @endif
                </div>
                @if($resultado['paciente'])
                    <a href="{{ route('admision.editar', $resultado['paciente']) }}" class="btn btn-success">Editar</a>
                @else
                    <a href="{{ route('admision.nuevo', $resultado['datos']) }}" class="btn btn-warning">Agregar</a>
                @endif
            </div>
        @endif
    </div>
</div>

<div class="row g-4">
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
                            <td class="text-end"><a href="{{ route('admision.editar', ['paciente' => $t->paciente_id, 'turno_id' => $t->id]) }}" class="btn btn-sm btn-success">Admitir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No hay turnos pendientes hoy.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-semibold"><i class="bi bi-people"></i> Admitidos hoy</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead><tr><th>N°</th><th>Hora</th><th>Paciente</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                    @forelse($admitidosHoy as $a)
                        <tr>
                            <td class="fw-bold">{{ $a->orden ?: $a->id }}</td>
                            <td>{{ $a->created_at->format('H:i') }}</td>
                            <td>{{ $a->paciente->nombre_completo }}</td>
                            <td>
                                <span class="badge text-bg-{{ $a->color_estado }}">{{ $a->estado_texto }}</span>
                                @if($a->estado === 'X')<div class="text-muted">{{ $a->motivo_cancelacion }}</div>@endif
                            </td>
                            <td class="text-end">
                                {{-- Si el paciente no vino, se cancela y sale de las listas de Preconsulta y Consulta --}}
                                @if(in_array($a->estado, ['A', 'P', 'R']))
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalCancelar"
                                            data-url="{{ route('admision.cancelar', $a) }}" data-nombre="{{ $a->paciente->nombre_completo }}">Cancelar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Todavía no hay admisiones hoy.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- Cancelar la atención de un paciente que no vino --}}
<div class="modal fade" id="modalCancelar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="form-cancelar" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Cancelar atención</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="fw-semibold mb-2" id="cancelar-paciente"></p>
                    <label class="form-label" for="motivo_cancelacion">Motivo *</label>
                    <select name="motivo_cancelacion" id="motivo_cancelacion" class="form-select" required>
                        <option value="">Seleccione…</option>
                        @foreach(\App\Models\Atencion::MOTIVOS_CANCELACION as $motivo)
                            <option value="{{ $motivo }}">{{ $motivo }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">El paciente sale de las listas de Preconsulta y Consulta. La cancelación queda registrada.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button>
                    <button class="btn btn-danger">Cancelar atención</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Muestra solo los campos que corresponden al tipo de documento elegido
    const radios = document.querySelectorAll('input[name="tipo_documento"]');
    const panelDoc = document.getElementById('panel-doc');
    const panelSin = document.getElementById('panel-sin');
    const desconocido = document.getElementById('desconocido');
    const sinConocido = document.getElementById('sin-conocido');
    const sinDesconocido = document.getElementById('sin-desconocido');

    function actualizar() {
        const tipo = document.querySelector('input[name="tipo_documento"]:checked')?.value;
        panelDoc.classList.toggle('d-none', tipo === '3');
        panelSin.classList.toggle('d-none', tipo !== '3');
        document.getElementById('numero_documento').disabled = (tipo === '3');
        document.getElementById('lbl-doc').textContent = tipo === '2' ? 'Número de pasaporte o documento extranjero' : 'Número de cédula';
        // Dentro de "No tiene": datos conocidos o paciente desconocido
        sinConocido.classList.toggle('d-none', desconocido.checked);
        sinDesconocido.classList.toggle('d-none', !desconocido.checked);
        sinConocido.querySelectorAll('input').forEach(i => i.disabled = desconocido.checked || tipo !== '3');
        sinDesconocido.querySelectorAll('input').forEach(i => i.disabled = !desconocido.checked || tipo !== '3');
        desconocido.disabled = tipo !== '3';
    }
    radios.forEach(r => r.addEventListener('change', actualizar));
    desconocido.addEventListener('change', actualizar);
    actualizar();
</script>
@endpush

@push('scripts')
<script>
    document.getElementById('modalCancelar')?.addEventListener('show.bs.modal', e => {
        document.getElementById('form-cancelar').action = e.relatedTarget.dataset.url;
        document.getElementById('cancelar-paciente').textContent = e.relatedTarget.dataset.nombre;
    });
</script>
@endpush

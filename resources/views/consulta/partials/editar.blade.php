@php
    $paciente = $atencion->paciente;
    $servicioActual = old('servicio', $atencion->servicio_nombre);
    $privacidad = (string) old('proteccion_privacidad', (int) $valores['proteccion_privacidad']);
    $esquema = old('esquema_vacunacion', $valores['esquema_vacunacion'] === null ? '' : (int) $valores['esquema_vacunacion']);
    $destinoActual = old('destino_paciente', $consulta->destino_paciente ?? '');
    $vias = ['Oral', 'Intravenosa', 'Intramuscular', 'Subcutánea', 'Tópica', 'Inhalatoria', 'Sublingual', 'Rectal', 'Oftálmica', 'Ótica', 'Nasal', 'Vaginal'];
    $inicial = [
        'diagnosticos'   => old('diagnosticos', $filas['diagnosticos']),
        'estudios'       => old('estudios', $filas['estudios']),
        'recetas'        => old('recetas', $filas['recetas']),
        'procedimientos' => old('procedimientos', $filas['procedimientos']),
    ];
@endphp

{{-- Formularios auxiliares (fuera del formulario principal) --}}
<form id="formLlamar" method="POST" action="{{ route('consulta.llamar', $atencion) }}" class="d-none">@csrf</form>
<form id="formIngreso" method="POST" action="{{ route('consulta.ingreso', $atencion) }}" class="d-none">@csrf</form>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap gap-4 align-items-center">
        <div>
            <small class="text-muted d-block">Paciente</small>
            <strong class="fs-5">{{ $paciente->nombre_completo }}</strong>
        </div>
        <div><small class="text-muted d-block">Sexo</small><strong>{{ ['M' => 'Masculino', 'F' => 'Femenino', 'I' => 'Indefinido'][$paciente->sexo] ?? $paciente->sexo }}</strong></div>
        <div><small class="text-muted d-block">Edad</small><strong>{{ $paciente->edad }} años</strong></div>
        <div><small class="text-muted d-block">Documento</small><strong>{{ $paciente->numero_documento }}</strong></div>
        <div><small class="text-muted d-block">Nº consulta (orden)</small><strong>{{ $atencion->numero_orden }}</strong></div>
        <div><small class="text-muted d-block">Tipo de consulta</small><strong>{{ $atencion->tipo_atencion }}</strong></div>

        <div class="ms-auto d-flex gap-2">
            <button type="submit" form="formLlamar" class="btn btn-warning" title="Llamar al paciente (campana)">
                <i class="fa-solid fa-bell"></i>
            </button>
            <button type="submit" form="formIngreso" class="btn btn-success" title="El paciente ingresó al consultorio">
                <i class="fa-solid fa-user-doctor"></i>
            </button>
        </div>
    </div>
    @if ($atencion->llamado_at || $atencion->ingreso_consultorio_at)
        <div class="card-footer small text-muted">
            @if ($atencion->llamado_at) <i class="fa-solid fa-bell me-1"></i>Llamado a las {{ $atencion->llamado_at->format('H:i') }} @endif
            @if ($atencion->ingreso_consultorio_at) · <i class="fa-solid fa-door-open me-1"></i>Ingresó al consultorio a las {{ $atencion->ingreso_consultorio_at->format('H:i') }} @endif
        </div>
    @endif
</div>

@if ($paciente->seguro_medico)
    <div class="alert alert-danger py-2"><i class="fa-solid fa-shield-heart me-1"></i> Seguro médico: <strong>{{ $paciente->seguro_medico }}</strong></div>
@endif
@if ($atencion->estado === 'A')
    <div class="alert alert-warning py-2">El paciente aún no completó la preconsulta. Puede registrarla desde <a href="{{ route('preconsulta.edit', $atencion) }}">Preconsulta</a>.</div>
@endif
@if ($atencion->tipo_cambiado)
    <div class="alert alert-danger py-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> El tipo de consulta ha sido modificado. Por favor reasigne al doctor.</div>
@endif

@if ($errors->any() && !$errors->has('profesional_id'))
    <div class="alert alert-danger">
        <strong>No se pudo guardar la consulta:</strong>
        <ul class="mb-0">
            @foreach (collect($errors->all())->unique() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('consulta.update', $atencion) }}" id="formConsulta" novalidate>
    @csrf
    @method('PUT')

    {{-- ============ DATOS DEL PACIENTE ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><i class="fa-solid fa-id-card me-2"></i>Datos del paciente</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="esquema_vacunacion">Esquema de vacunación al día para la edad</label>
                    <select name="esquema_vacunacion" id="esquema_vacunacion" class="form-select">
                        <option value="">Sin dato</option>
                        <option value="1" @selected((string) $esquema === '1')>Sí</option>
                        <option value="0" @selected((string) $esquema === '0')>No</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="proteccion_privacidad">Protección de privacidad</label>
                    <select name="proteccion_privacidad" id="proteccion_privacidad" class="form-select">
                        <option value="0" @selected($privacidad === '0')>No</option>
                        <option value="1" @selected($privacidad === '1')>Sí</option>
                    </select>
                    <small class="text-muted">Código de llamado: <strong>{{ $paciente->codigo_privacidad }}</strong></small>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="servicio">Servicio</label>
                    <select name="servicio" id="servicio" class="form-select">
                        @if (!$servicios->contains($servicioActual))
                            <option value="{{ $servicioActual }}" selected>{{ $servicioActual }}</option>
                        @endif
                        @foreach ($servicios as $s)
                            <option value="{{ $s }}" @selected($servicioActual === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="nro_consultorio">Nº de consultorio</label>
                    <input type="text" name="nro_consultorio" id="nro_consultorio" class="form-control" maxlength="20"
                           value="{{ old('nro_consultorio', $valores['nro_consultorio']) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- ============ DATOS DE PRECONSULTA ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold d-flex justify-content-between align-items-center" role="button"
             data-bs-toggle="collapse" data-bs-target="#colPre" aria-expanded="false">
            <span><i class="fa-solid fa-heart-pulse me-2"></i>Datos de preconsulta</span>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div id="colPre" class="collapse">
            <div class="card-body">
                @if ($pre)
                    <div class="row g-2 small">
                        <div class="col-md-3"><span class="text-muted">Temperatura:</span> {{ $pre->temperatura ?? '—' }} °C</div>
                        <div class="col-md-3"><span class="text-muted">Presión arterial:</span> {{ $pre->presion_arterial ?? '—' }} mmHg</div>
                        <div class="col-md-3"><span class="text-muted">Frec. respiratoria:</span> {{ $pre->frecuencia_respiratoria ?? '—' }} resp/min</div>
                        <div class="col-md-3"><span class="text-muted">Pulso:</span> {{ $pre->pulso ?? '—' }} bpm</div>
                        <div class="col-md-3"><span class="text-muted">Sat. O₂:</span> {{ $pre->saturacion_oxigeno ?? '—' }} %</div>
                        <div class="col-md-3"><span class="text-muted">Peso:</span> {{ $pre->peso ?? '—' }} kg</div>
                        <div class="col-md-3"><span class="text-muted">Talla:</span> {{ $pre->talla ?? '—' }} cm</div>
                        <div class="col-md-3"><span class="text-muted">IMC:</span> {{ $pre->imc ?? '—' }}</div>
                        <div class="col-md-3"><span class="text-muted">Circ. abdominal:</span> {{ $pre->circunferencia_abdominal ?? '—' }} cm</div>
                        @if ($pre->embarazada)
                            <div class="col-md-3"><span class="text-muted">Embarazada:</span> Sí · FUM {{ optional($pre->fum)->format('d/m/Y') }} ({{ $pre->semanas_gestacion }} sem.)</div>
                        @endif
                        @if ($atencion->nivel_urgencia)
                            <div class="col-md-3"><span class="text-muted">RAC:</span> {{ $atencion->nivel_urgencia }}</div>
                        @endif
                    </div>
                    <a href="{{ route('preconsulta.edit', $atencion) }}" class="btn btn-sm btn-outline-secondary mt-3">
                        <i class="fa-solid fa-pen me-1"></i> Modificar signos vitales
                    </a>
                @else
                    <p class="mb-0 text-muted">Sin preconsulta registrada.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ============ MOTIVO / HISTORIA / EXAMEN ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><i class="fa-solid fa-notes-medical me-2"></i>Datos de la consulta</div>
        <div class="card-body">
            @php
                $textos = [
                    ['motivo_consulta', 'Motivo de consulta', $valores['motivo_consulta']],
                    ['anamnesis', 'Historia actual · Impresión diagnóstica', $consulta->anamnesis ?? ''],
                    ['examen_fisico', 'Evolución / Otros datos (examen físico)', $consulta->examen_fisico ?? ''],
                ];
            @endphp
            @foreach ($textos as [$name, $label, $valor])
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold mb-0" for="{{ $name }}">{{ $label }}</label>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-voz="#{{ $name }}">
                            <i class="fa-solid fa-microphone me-1"></i> Grabar
                        </button>
                    </div>
                    <textarea name="{{ $name }}" id="{{ $name }}" rows="3" class="form-control">{{ old($name, $valor) }}</textarea>
                </div>
            @endforeach

            <div class="col-md-3 p-0">
                <label class="form-label fw-semibold" for="hba1c">HbA1c [%]</label>
                <input type="text" name="hba1c" id="hba1c" inputmode="decimal" class="form-control" placeholder="Ej. 6,5"
                       value="{{ old('hba1c', $consulta->hba1c ?? '') }}">
            </div>
        </div>
    </div>

    {{-- ============ DIAGNÓSTICO ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><span class="text-danger">*</span> Diagnóstico (CIE-10) <small class="text-muted fw-normal">· hasta 6 por atención</small></div>
        <div class="card-body">
            <div class="repetidor" data-nombre="diagnosticos" data-max="6" data-template="tplDx" data-inicial="{{ json_encode($inicial['diagnosticos']) }}">
                <div class="filas"></div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-agregar><i class="fa-solid fa-plus me-1"></i> Agregar diagnóstico</button>
                <small class="text-muted ms-2 contador"></small>
            </div>
            <small class="text-muted d-block mt-2">Escriba al menos 2 caracteres del código, o 4 del nombre, para buscar en el catálogo CIE-10.</small>
        </div>
    </div>

    {{-- ============ ESTUDIOS ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><i class="fa-solid fa-vial me-2"></i>Estudios solicitados <small class="text-muted fw-normal">· opcional, hasta 12</small></div>
        <div class="card-body">
            <div class="repetidor" data-nombre="estudios" data-max="12" data-template="tplEst" data-inicial="{{ json_encode($inicial['estudios']) }}">
                <div class="filas"></div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-agregar><i class="fa-solid fa-plus me-1"></i> Agregar estudio</button>
                <small class="text-muted ms-2 contador"></small>
            </div>
        </div>
    </div>

    {{-- ============ RECETA ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><i class="fa-solid fa-prescription-bottle-medical me-2"></i>Receta médica <small class="text-muted fw-normal">· hasta 16 medicamentos o insumos</small></div>
        <div class="card-body">
            <div class="repetidor" data-nombre="recetas" data-max="16" data-template="tplRec" data-inicial="{{ json_encode($inicial['recetas']) }}">
                <div class="filas"></div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-agregar><i class="fa-solid fa-plus me-1"></i> Agregar medicamento</button>
                <small class="text-muted ms-2 contador"></small>
            </div>

            <div class="mt-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-semibold mb-0" for="indicaciones">Indicaciones</label>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-voz="#indicaciones">
                        <i class="fa-solid fa-microphone me-1"></i> Grabar
                    </button>
                </div>
                <textarea name="indicaciones" id="indicaciones" rows="2" class="form-control">{{ old('indicaciones', $consulta->indicaciones ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- ============ PROCEDIMIENTOS ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><i class="fa-solid fa-syringe me-2"></i>Procedimientos (CIE-9) <small class="text-muted fw-normal">· hasta 6</small></div>
        <div class="card-body">
            <div class="repetidor" data-nombre="procedimientos" data-max="6" data-template="tplProc" data-inicial="{{ json_encode($inicial['procedimientos']) }}">
                <div class="filas"></div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-agregar><i class="fa-solid fa-plus me-1"></i> Agregar procedimiento</button>
                <small class="text-muted ms-2 contador"></small>
            </div>
        </div>
    </div>

    {{-- ============ DESTINO ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><span class="text-danger">*</span> Destino del paciente</div>
        <div class="card-body">
            <div class="col-md-5 p-0">
                <select name="destino_paciente" id="destino_paciente" class="form-select">
                    <option value="">Seleccione…</option>
                    @foreach ($destinos as $d)
                        <option value="{{ $d }}" @selected($destinoActual === $d)>{{ $d }}</option>
                    @endforeach
                </select>
                <small id="avisoFuga" class="text-muted d-none">Con este destino se puede guardar sin completar los campos obligatorios.</small>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalReasignar">
            <i class="fa-solid fa-user-doctor me-1"></i> Re-Asignar profesional
        </button>
        <a href="{{ route('consulta.index') }}" class="btn btn-outline-secondary ms-auto"><i class="fa-solid fa-arrow-left me-1"></i> Volver a la lista</a>
    </div>
</form>

{{-- ============ PLANTILLAS DE FILAS ============ --}}
<datalist id="dlCieCodigo"></datalist>
<datalist id="dlCieNombre"></datalist>
<datalist id="dlVias">@foreach ($vias as $v)<option value="{{ $v }}">@endforeach</datalist>

<template id="tplDx">
    <div class="fila row g-2 mb-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small mb-0">Código CIE-10</label>
            <input type="text" class="form-control form-control-sm text-uppercase" name="diagnosticos[__I__][codigo]" data-campo="codigo" list="dlCieCodigo" maxlength="10" autocomplete="off">
        </div>
        <div class="col-md-6">
            <label class="form-label small mb-0">Nombre CIE-10</label>
            <input type="text" class="form-control form-control-sm" name="diagnosticos[__I__][nombre]" data-campo="nombre" list="dlCieNombre" maxlength="255" autocomplete="off">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">¿Diagnóstico nuevo?</label>
            <select class="form-select form-select-sm" name="diagnosticos[__I__][es_nuevo]" data-campo="es_nuevo">
                <option value="">Seleccione…</option><option value="1">Sí</option><option value="0">No</option>
            </select>
        </div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-quitar title="Quitar"><i class="fa-solid fa-xmark"></i></button></div>
    </div>
</template>

<template id="tplEst">
    <div class="fila row g-2 mb-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small mb-0">Código del estudio</label>
            <input type="text" class="form-control form-control-sm" name="estudios[__I__][codigo]" data-campo="codigo" maxlength="50">
        </div>
        <div class="col-md-5">
            <label class="form-label small mb-0">Nombre del estudio</label>
            <input type="text" class="form-control form-control-sm" name="estudios[__I__][nombre]" data-campo="nombre" maxlength="255">
        </div>
        <div class="col-md-4">
            <label class="form-label small mb-0">Nota</label>
            <input type="text" class="form-control form-control-sm" name="estudios[__I__][nota]" data-campo="nota" maxlength="255">
        </div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-quitar title="Quitar"><i class="fa-solid fa-xmark"></i></button></div>
    </div>
</template>

<template id="tplRec">
    <div class="fila row g-2 mb-3 align-items-end border-bottom pb-2">
        <div class="col-md-2">
            <label class="form-label small mb-0">Código</label>
            <input type="text" class="form-control form-control-sm" name="recetas[__I__][codigo]" data-campo="codigo" maxlength="50">
        </div>
        <div class="col-md-4">
            <label class="form-label small mb-0">Producto</label>
            <input type="text" class="form-control form-control-sm" name="recetas[__I__][producto]" data-campo="producto" maxlength="255">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">Vía de administración</label>
            <input type="text" class="form-control form-control-sm" name="recetas[__I__][via]" data-campo="via" list="dlVias" maxlength="60">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Dosis</label>
            <input type="text" inputmode="decimal" class="form-control form-control-sm" name="recetas[__I__][dosis]" data-campo="dosis">
        </div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-quitar title="Quitar"><i class="fa-solid fa-xmark"></i></button></div>

        <div class="col-md-2">
            <label class="form-label small mb-0">Cada (horas)</label>
            <input type="number" min="1" max="168" class="form-control form-control-sm" name="recetas[__I__][cada_horas]" data-campo="cada_horas">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Durante (días, máx. 30)</label>
            <input type="number" min="1" max="30" class="form-control form-control-sm" name="recetas[__I__][durante_dias]" data-campo="durante_dias">
            <div class="text-danger small d-none" data-aviso-dias>La duración no puede superar los 30 días</div>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Cantidad</label>
            <input type="number" min="1" class="form-control form-control-sm" name="recetas[__I__][cantidad]" data-campo="cantidad">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-sm btn-outline-secondary w-100" data-precalcular><i class="fa-solid fa-calculator me-1"></i> Pre-cálculo</button>
        </div>
    </div>
</template>

<template id="tplProc">
    <div class="fila row g-2 mb-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small mb-0">Código CIE-9</label>
            <input type="text" class="form-control form-control-sm" name="procedimientos[__I__][codigo]" data-campo="codigo" maxlength="50">
        </div>
        <div class="col-md-4">
            <label class="form-label small mb-0">Nombre del procedimiento</label>
            <input type="text" class="form-control form-control-sm" name="procedimientos[__I__][nombre]" data-campo="nombre" maxlength="255">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Estado</label>
            <select class="form-select form-select-sm" name="procedimientos[__I__][estado]" data-campo="estado">
                <option value="">Seleccione…</option>
                @foreach ($estadosProc as $e)<option value="{{ $e }}">{{ $e }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">Nota</label>
            <input type="text" class="form-control form-control-sm" name="procedimientos[__I__][nota]" data-campo="nota" maxlength="255">
        </div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-quitar title="Quitar"><i class="fa-solid fa-xmark"></i></button></div>
    </div>
</template>

@include('shared.reasignar')
@include('shared.voz')

@push('scripts')
<script>
(function () {
    // ---------- Filas dinámicas (diagnósticos, estudios, receta, procedimientos) ----------
    document.querySelectorAll('.repetidor').forEach(function (rep) {
        const max = parseInt(rep.dataset.max, 10);
        const tpl = document.getElementById(rep.dataset.template);
        const cont = rep.querySelector('.filas');
        const btnAdd = rep.querySelector('[data-agregar]');
        const contador = rep.querySelector('.contador');
        let indice = 0;

        function actualizar() {
            const n = cont.children.length;
            btnAdd.disabled = n >= max;
            contador.textContent = n + ' de ' + max;
        }

        function agregar(valores) {
            if (cont.children.length >= max) return;
            const html = tpl.innerHTML.replace(/__I__/g, indice++);
            const wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            const fila = wrap.firstElementChild;
            if (valores) {
                Object.keys(valores).forEach(function (k) {
                    const el = fila.querySelector('[data-campo="' + k + '"]');
                    if (el && valores[k] !== null) el.value = valores[k];
                });
            }
            cont.appendChild(fila);
            actualizar();
        }

        btnAdd.addEventListener('click', function () { agregar(); });

        rep.addEventListener('click', function (e) {
            const quitar = e.target.closest('[data-quitar]');
            if (quitar) { quitar.closest('.fila').remove(); actualizar(); return; }

            const pre = e.target.closest('[data-precalcular]');
            if (pre) {
                const fila = pre.closest('.fila');
                const g = (c) => parseFloat(String(fila.querySelector('[data-campo="' + c + '"]').value).replace(',', '.'));
                const dosis = g('dosis'), cada = g('cada_horas'), dias = g('durante_dias');
                if (dosis > 0 && cada > 0 && dias > 0) {
                    fila.querySelector('[data-campo="cantidad"]').value = Math.ceil(dosis * (24 / cada) * dias);
                } else {
                    alert('Complete dosis, "cada" (horas) y "durante" (días) para calcular la cantidad.');
                }
            }
        });

        rep.addEventListener('input', function (e) {
            if (e.target.dataset.campo === 'durante_dias') {
                const aviso = e.target.parentElement.querySelector('[data-aviso-dias]');
                if (aviso) aviso.classList.toggle('d-none', !(parseInt(e.target.value, 10) > 30));
            }
        });

        let inicial = [];
        try { inicial = JSON.parse(rep.dataset.inicial || '[]') || []; } catch (e) { inicial = []; }
        if (!Array.isArray(inicial)) inicial = Object.values(inicial);
        inicial.forEach(agregar);
        if (rep.dataset.nombre === 'diagnosticos' && cont.children.length === 0) agregar();
        actualizar();
    });

    // ---------- Autocompletado CIE-10 ----------
    const urlCie = @json(route('consulta.cie10'));
    const cache = {};
    let temporizador = null;

    function buscarCie(campo, q, datalist) {
        clearTimeout(temporizador);
        temporizador = setTimeout(function () {
            fetch(urlCie + '?campo=' + campo + '&q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (items) {
                    datalist.innerHTML = '';
                    items.forEach(function (it) {
                        cache[it.codigo] = it.nombre;
                        const o = document.createElement('option');
                        o.value = campo === 'codigo' ? it.codigo : it.nombre;
                        o.label = campo === 'codigo' ? it.nombre : it.codigo;
                        datalist.appendChild(o);
                    });
                })
                .catch(function () {});
        }, 250);
    }

    document.querySelector('[data-nombre="diagnosticos"]').addEventListener('input', function (e) {
        const el = e.target, campo = el.dataset.campo, q = el.value.trim();
        if (campo === 'codigo' && q.length >= 2) buscarCie('codigo', q, document.getElementById('dlCieCodigo'));
        if (campo === 'nombre' && q.length >= 4) buscarCie('nombre', q, document.getElementById('dlCieNombre'));
    });

    document.querySelector('[data-nombre="diagnosticos"]').addEventListener('change', function (e) {
        const el = e.target, fila = el.closest('.fila');
        if (!fila) return;
        const codigo = fila.querySelector('[data-campo="codigo"]'), nombre = fila.querySelector('[data-campo="nombre"]');
        if (el.dataset.campo === 'codigo') {
            codigo.value = codigo.value.toUpperCase();
            if (cache[codigo.value]) nombre.value = cache[codigo.value];
        }
        if (el.dataset.campo === 'nombre') {
            const hallado = Object.keys(cache).find(function (c) { return cache[c] === nombre.value; });
            if (hallado) codigo.value = hallado;
        }
    });

    // ---------- Destino "Fuga" ----------
    const destino = document.getElementById('destino_paciente');
    function avisoFuga() {
        document.getElementById('avisoFuga').classList.toggle('d-none', destino.value !== @json(\App\Models\Consulta::DESTINO_FUGA));
    }
    destino.addEventListener('change', avisoFuga);
    avisoFuga();
})();
</script>
@endpush

@php
    $paciente = $atencion->paciente;
    $servicio = $atencion->servicio_nombre;
    $mujerFertil = $paciente->sexo === 'F' && $paciente->edad >= 8 && $paciente->edad <= 59;
    $esPani = $servicio === 'Consultorio PANI';
    $esIra  = in_array($servicio, ['Urgencias IRA Adultos', 'Urgencias IRA Pediátricos'], true);
    $bloqueado = $atencion->estado === 'C';
    $tipoActual = old('tipo_atencion', $atencion->tipo_atencion);
    $embarazadaActual = old('embarazada', isset($pre) && $pre && $pre->embarazada !== null ? (int) $pre->embarazada : '');
@endphp

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap gap-4 align-items-center">
        <div>
            <small class="text-muted d-block">Paciente</small>
            <strong class="fs-5">{{ $paciente->nombre_completo }}</strong>
            @if ($paciente->sexo)<span class="badge text-bg-light border ms-1">{{ $paciente->sexo }}</span>@endif
        </div>
        <div><small class="text-muted d-block">Edad</small><strong>{{ $paciente->edad }} años</strong></div>
        <div><small class="text-muted d-block">Documento</small><strong>{{ $paciente->numero_documento }}</strong></div>
        <div><small class="text-muted d-block">Nº de orden</small><strong>{{ $atencion->numero_orden }}</strong></div>
        <div><small class="text-muted d-block">Servicio</small><strong>{{ $servicio }}</strong></div>
        <div><small class="text-muted d-block">Profesional</small><strong>{{ $atencion->profesional->nombre ?? 'Sin asignar' }}</strong></div>
    </div>
</div>

@if ($atencion->tipo_cambiado)
    <div class="alert alert-danger">
        <i class="fa-solid fa-triangle-exclamation me-1"></i>
        El tipo de consulta ha sido modificado. Por favor reasigne al doctor.
    </div>
@endif

@if ($bloqueado)
    <div class="alert alert-secondary">La consulta de este paciente ya fue completada: la preconsulta se muestra solo en modo lectura.</div>
@endif

@if ($errors->any() && !$errors->has('profesional_id'))
    <div class="alert alert-danger">
        <strong>Revise los siguientes datos:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('preconsulta.update', $atencion) }}" id="formPreconsulta" novalidate>
    @csrf
    @method('PUT')

    <fieldset @disabled($bloqueado)>
        <div class="card mb-3">
            <div class="card-header fw-semibold"><i class="fa-solid fa-heart-pulse me-2"></i>Signos vitales</div>
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="tipo_atencion"><span class="text-danger">*</span> Tipo de consulta</label>
                        <select name="tipo_atencion" id="tipo_atencion" class="form-select">
                            @foreach (\App\Models\Atencion::TIPOS as $t)
                                <option value="{{ $t }}" @selected($tipoActual === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3" id="grupoUrgencia" style="{{ $tipoActual === 'Urgencia' ? '' : 'display:none' }}">
                        <label class="form-label fw-semibold" for="nivel_urgencia"><span class="text-danger">*</span> Nivel de urgencia (RAC)</label>
                        <select name="nivel_urgencia" id="nivel_urgencia" class="form-select">
                            <option value="">Seleccione…</option>
                            @foreach ($niveles as $nivel => $desc)
                                <option value="{{ $nivel }}" @selected(old('nivel_urgencia', $atencion->nivel_urgencia) === $nivel)>{{ $nivel }} · {{ $desc }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if ($mujerFertil)
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" for="embarazada"><span class="text-danger">*</span> ¿Embarazada?</label>
                            <select name="embarazada" id="embarazada" class="form-select">
                                <option value="">Seleccione…</option>
                                <option value="1" @selected((string) $embarazadaActual === '1')>Sí</option>
                                <option value="0" @selected((string) $embarazadaActual === '0')>No</option>
                            </select>
                        </div>
                        <div class="col-md-3" id="grupoFum" style="{{ (string) $embarazadaActual === '1' ? '' : 'display:none' }}">
                            <label class="form-label fw-semibold" for="fum"><span class="text-danger">*</span> FUM</label>
                            <input type="date" name="fum" id="fum" class="form-control"
                                   max="{{ now()->toDateString() }}"
                                   value="{{ old('fum', isset($pre) && $pre && $pre->fum ? $pre->fum->toDateString() : '') }}">
                            <small class="text-muted">Semanas de gestación: <strong id="semanasGestacion">—</strong></small>
                        </div>
                    @endif
                </div>

                <hr>

                <div class="row g-3">
                    @php
                        $campos = [
                            ['temperatura', 'Temperatura corporal (°C)', false, 'text'],
                            ['presion_arterial', 'Presión arterial (mmHg)', false, 'text'],
                            ['frecuencia_respiratoria', 'Frecuencia respiratoria (resp/min)', false, 'text'],
                            ['pulso', 'Pulso (bpm)', false, 'text'],
                            ['saturacion_oxigeno', 'Saturación de oxígeno (%)', $esIra, 'text'],
                            ['peso', 'Peso (kg)', $esPani, 'text'],
                            ['talla', 'Talla (cm)', $esPani, 'text'],
                            ['circunferencia_abdominal', 'Circunferencia abdominal (cm)', false, 'text'],
                        ];
                    @endphp
                    @foreach ($campos as [$name, $label, $req, $type])
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label fw-semibold" for="{{ $name }}">
                                @if ($req)<span class="text-danger">*</span> @endif{{ $label }}
                            </label>
                            <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
                                   inputmode="decimal" autocomplete="off"
                                   class="form-control @error($name) is-invalid @enderror"
                                   placeholder="{{ $name === 'presion_arterial' ? '120/80' : '' }}"
                                   value="{{ old($name, $pre->{$name} ?? '') }}">
                            <div class="text-danger small d-none" data-alerta="{{ $name }}">Valor fuera de un rango lógico, verifique la unidad.</div>
                        </div>
                    @endforeach

                    <div class="col-md-3 col-sm-6">
                        <label class="form-label fw-semibold">IMC (automático)</label>
                        <input type="text" id="imc" class="form-control" readonly value="{{ $pre->imc ?? '' }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-comment-medical me-2"></i>Motivo de consulta</span>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-voz="#motivo_consulta">
                    <i class="fa-solid fa-microphone me-1"></i> Grabar
                </button>
            </div>
            <div class="card-body">
                <textarea name="motivo_consulta" id="motivo_consulta" rows="3" maxlength="255" class="form-control"
                          placeholder="Escriba el motivo de consulta o use el botón Grabar">{{ old('motivo_consulta', $pre->motivo_consulta ?? $atencion->motivo ?? '') }}</textarea>
            </div>
        </div>
    </fieldset>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <button type="submit" class="btn btn-primary" @disabled($bloqueado)><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>

        @if (!$bloqueado)
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalReasignar"
                    @disabled(!$pre) title="{{ $pre ? '' : 'Guarde primero los signos vitales' }}">
                <i class="fa-solid fa-user-doctor me-1"></i> Re-Asignar profesional
            </button>
        @endif

        <a href="{{ route('preconsulta.index') }}" class="btn btn-outline-secondary ms-auto"><i class="fa-solid fa-arrow-left me-1"></i> Volver</a>
    </div>
</form>

<small class="text-muted d-block mb-3">
    Cambio de tipo de consulta: modifique el campo «Tipo de consulta», guarde y luego use «Re-Asignar profesional».
</small>

@include('shared.reasignar')
@include('shared.voz')

@push('scripts')
<script>
(function () {
    const form = document.getElementById('formPreconsulta');
    const num = (id) => {
        const el = document.getElementById(id);
        if (!el) return NaN;
        return parseFloat(String(el.value).replace(',', '.'));
    };

    // Rangos lógicos (alerta visual; la validación definitiva se hace en el servidor)
    const rangos = {
        temperatura: [30, 45], frecuencia_respiratoria: [5, 80], pulso: [20, 250],
        saturacion_oxigeno: [50, 100], peso: [0.3, 400], talla: [20, 250], circunferencia_abdominal: [20, 300]
    };
    Object.keys(rangos).forEach(function (id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', function () {
            const v = num(id);
            const aviso = document.querySelector('[data-alerta="' + id + '"]');
            const fuera = !isNaN(v) && (v < rangos[id][0] || v > rangos[id][1]);
            aviso.classList.toggle('d-none', !fuera);
            el.classList.toggle('is-invalid', fuera);
        });
    });

    // IMC automático
    function calcularImc() {
        const peso = num('peso'), talla = num('talla');
        const imc = document.getElementById('imc');
        imc.value = (peso > 0 && talla > 0) ? (peso / Math.pow(talla / 100, 2)).toFixed(1) : '';
    }
    ['peso', 'talla'].forEach(function (id) { document.getElementById(id).addEventListener('input', calcularImc); });

    // Tipo de consulta -> nivel de urgencia
    const tipo = document.getElementById('tipo_atencion');
    tipo.addEventListener('change', function () {
        document.getElementById('grupoUrgencia').style.display = tipo.value === 'Urgencia' ? '' : 'none';
    });

    // Embarazo -> FUM y semanas de gestación
    const emb = document.getElementById('embarazada'), fum = document.getElementById('fum');
    function semanas() {
        const out = document.getElementById('semanasGestacion');
        if (!fum || !out || !fum.value) { if (out) out.textContent = '—'; return; }
        const dias = Math.floor((Date.now() - new Date(fum.value + 'T00:00:00').getTime()) / 86400000);
        out.textContent = dias >= 0 ? Math.floor(dias / 7) + ' semanas' : '—';
    }
    if (emb) {
        emb.addEventListener('change', function () {
            document.getElementById('grupoFum').style.display = emb.value === '1' ? '' : 'none';
        });
        fum.addEventListener('input', semanas);
        semanas();
    }
    calcularImc();

    // "Hay campos vacíos. ¿Seguro que desea guardar?"
    form.addEventListener('submit', function (e) {
        const opcionales = ['temperatura', 'presion_arterial', 'frecuencia_respiratoria', 'pulso', 'saturacion_oxigeno', 'peso', 'talla', 'circunferencia_abdominal', 'motivo_consulta'];
        let vacios = 0;
        opcionales.forEach(function (id) {
            const el = document.getElementById(id);
            const vacio = el && el.value.trim() === '';
            el.classList.toggle('border-warning', vacio);
            if (vacio) vacios++;
        });
        if (vacios > 0 && !confirm('Hay campos vacíos. ¿Seguro que desea guardar?')) {
            e.preventDefault();
        }
    });
})();
</script>
@endpush

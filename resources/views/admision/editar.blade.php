@extends('layouts.app')
@section('titulo', 'Admisión: Editar')

@section('contenido')
@php
    $p = $paciente;
    $desc = $modo === 'desconocido';
    $bloquea = $modo === 'conocido';   // nombre, apellido y fecha ya vienen de la búsqueda

    // Valor de un campo: lo escrito antes (si hubo error) o lo guardado del paciente
    $v = fn ($campo, $defecto = '') => old($campo, $p->$campo ?? $defecto);
    $inv = fn ($campo) => $errors->has($campo) ? 'is-invalid' : '';
    $esExtranjero = $modo === 'extranjero';

    $ayuda = [
        'cedula' => ['primary', 'Paciente con cédula paraguaya', 'Verifique que nombre, apellido, sexo y fecha de nacimiento coincidan con la cédula. Complete los campos con asterisco (*).'],
        'extranjero' => ['info', 'Paciente extranjero (pasaporte u otro documento)', 'Complete nombre, apellido, sexo, fecha de nacimiento y país de nacimiento. Si no nació en Paraguay, Departamento y Distrito de nacimiento pasan a "No aplica" y la nacionalidad se completa sola.'],
        'conocido' => ['warning', 'Paciente sin documento (código provisorio)', 'Nombre, apellido y fecha de nacimiento ya están cargados desde la búsqueda. Falta el sexo y los demás campos con asterisco (*).'],
        'desconocido' => ['secondary', 'Paciente desconocido', 'Solo el sexo es obligatorio (y el tipo de atención). El resto se completa automáticamente como "No aplica" o "NN".'],
    ][$modo];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Admisión: Editar</h1>
    <a href="{{ route('admision.index') }}" class="btn btn-outline-secondary">Volver a la búsqueda</a>
</div>

{{-- Qué tipo de formulario es (para que la recepcionista no se confunda) --}}
<div class="alert alert-{{ $ayuda[0] }} py-2">
    <b>{{ $ayuda[1] }}.</b> {{ $ayuda[2] }}
    @if($turno)<br><i class="bi bi-calendar-check"></i> Viene con turno de las {{ substr($turno->hora, 0, 5) }}.@endif
</div>

<form method="POST" action="{{ route('admision.guardar') }}" id="form-admision">
    @csrf
    <input type="hidden" name="paciente_id" value="{{ $p->exists ? $p->id : '' }}">
    <input type="hidden" name="tipo_documento" value="{{ $p->tipo_documento }}">
    <input type="hidden" name="numero_documento" value="{{ $p->numero_documento }}">
    <input type="hidden" name="turno_id" value="{{ $turno->id ?? '' }}">
    @if($desc)
        <input type="hidden" name="paciente_desconocido" value="1">
        <input type="hidden" name="anio_nacimiento" value="{{ old('anio_nacimiento', $p->fecha_nacimiento?->year) }}">
    @endif

    {{-- ============ DATOS BÁSICOS ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold">Datos básicos del paciente</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Número de identificación</label>
                    <input class="form-control bg-light" value="{{ $p->numero_documento }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Tipo de atención</label>
                    <select name="tipo_atencion" class="form-select {{ $inv('tipo_atencion') }}" required>
                        @foreach(\App\Models\Atencion::TIPOS as $t)
                            <option value="{{ $t }}" @selected(old('tipo_atencion', 'Externa') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Con este tipo se muestran los horarios de los profesionales.</div>
                </div>
                @unless($desc)
                <div class="col-md-4">
                    <label class="form-label d-block">Protección de privacidad</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="proteccion_privacidad" id="priv1" value="1" @checked((string) $v('proteccion_privacidad', 0) === '1')>
                        <label class="form-check-label" for="priv1">Sí</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="proteccion_privacidad" id="priv0" value="0" @checked((string) $v('proteccion_privacidad', 0) !== '1')>
                        <label class="form-check-label" for="priv0">No</label>
                    </div>
                    <div class="form-text">Si es Sí, se genera un código con las iniciales y el día y mes de nacimiento.</div>
                </div>
                @endunless

                @if($desc)
                    <div class="col-md-4"><label class="form-label">Nombre</label><input class="form-control bg-light" value="PACIENTE" readonly></div>
                    <div class="col-md-4"><label class="form-label">Apellido</label><input class="form-control bg-light" value="DESCONOCIDO" readonly></div>
                    <div class="col-md-4"><label class="form-label">Año de nacimiento</label><input class="form-control bg-light" value="{{ $p->fecha_nacimiento?->year }}" readonly></div>
                @else
                    <div class="col-md-3">
                        <label class="form-label"><span class="text-danger">*</span> Primer nombre</label>
                        <input name="primer_nombre" class="form-control {{ $inv('primer_nombre') }} {{ $bloquea ? 'bg-light' : '' }}" value="{{ $v('primer_nombre') }}" {{ $bloquea ? 'readonly' : 'required' }}>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Segundo nombre</label>
                        <input name="segundo_nombre" class="form-control {{ $bloquea ? 'bg-light' : '' }}" value="{{ $v('segundo_nombre') }}" {{ $bloquea ? 'readonly' : '' }}>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><span class="text-danger">*</span> Primer apellido</label>
                        <input name="primer_apellido" class="form-control {{ $inv('primer_apellido') }} {{ $bloquea ? 'bg-light' : '' }}" value="{{ $v('primer_apellido') }}" {{ $bloquea ? 'readonly' : 'required' }}>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Segundo apellido</label>
                        <input name="segundo_apellido" class="form-control {{ $bloquea ? 'bg-light' : '' }}" value="{{ $v('segundo_apellido') }}" {{ $bloquea ? 'readonly' : '' }}>
                    </div>
                @endif

                <div class="col-md-5">
                    <label class="form-label d-block"><span class="text-danger">*</span> Sexo</label>
                    @foreach(['M' => 'Masculino', 'F' => 'Femenino', 'I' => 'Indeterminado'] as $valor => $texto)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input {{ $inv('sexo') }}" type="radio" name="sexo" id="sexo{{ $valor }}" value="{{ $valor }}" @checked($v('sexo') === $valor) required>
                            <label class="form-check-label" for="sexo{{ $valor }}">{{ $texto }}</label>
                        </div>
                    @endforeach
                </div>

                @unless($desc)
                <div class="col-md-3">
                    <label class="form-label"><span class="text-danger">*</span> Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" max="{{ today()->toDateString() }}"
                           class="form-control {{ $inv('fecha_nacimiento') }} {{ $bloquea ? 'bg-light' : '' }}"
                           value="{{ old('fecha_nacimiento', $p->fecha_nacimiento?->format('Y-m-d')) }}" {{ $bloquea ? 'readonly' : 'required' }}>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Edad</label>
                    <input id="edad" class="form-control bg-light" readonly>
                </div>
                @endunless
            </div>
        </div>
    </div>

    @unless($desc)
    {{-- ============ LUGAR DE NACIMIENTO ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold">Lugar de nacimiento y datos personales</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> País de nacimiento</label>
                    <select name="pais_nacimiento" id="pais_nacimiento" class="form-select {{ $inv('pais_nacimiento') }}" required>
                        <option value="">Seleccione…</option>
                        @foreach(array_keys(config('his.paises')) as $pais)
                            <option value="{{ $pais }}" @selected($v('pais_nacimiento', $esExtranjero ? '' : 'PARAGUAY') === $pais)>{{ $pais }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Departamento</label>
                    <select name="departamento_nacimiento" id="departamento_nacimiento" class="form-select {{ $inv('departamento_nacimiento') }}">
                        <option value="">Seleccione…</option>
                        @foreach(config('his.departamentos') as $dep)
                            <option value="{{ $dep }}" @selected($v('departamento_nacimiento') === $dep)>{{ $dep }}</option>
                        @endforeach
                        <option value="No aplica" @selected($v('departamento_nacimiento') === 'No aplica')>No aplica</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Distrito</label>
                    <input name="distrito_nacimiento" id="distrito_nacimiento" list="lista-distritos-nac" class="form-control {{ $inv('distrito_nacimiento') }}" value="{{ $v('distrito_nacimiento') }}" autocomplete="off">
                    <datalist id="lista-distritos-nac"></datalist>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Nacionalidad</label>
                    <select name="nacionalidad" id="nacionalidad" class="form-select {{ $inv('nacionalidad') }}" required>
                        <option value="">Seleccione…</option>
                        @foreach(collect(config('his.paises'))->values()->unique()->sort()->values() as $nac)
                            <option value="{{ $nac }}" @selected($v('nacionalidad', $esExtranjero ? '' : 'PARAGUAYA') === $nac)>{{ $nac }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pueblo indígena</label>
                    <select name="pueblo_indigena" id="pueblo_indigena" class="form-select">
                        <option value="">—</option>
                        @foreach(config('his.pueblos_indigenas') as $pueblo)
                            <option value="{{ $pueblo }}" @selected($v('pueblo_indigena') === $pueblo)>{{ $pueblo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Estado conyugal</label>
                    <select name="estado_conyugal" id="estado_conyugal" class="form-select {{ $inv('estado_conyugal') }}" required>
                        <option value="">Seleccione…</option>
                        @foreach(config('his.estado_conyugal') as $estado)
                            <option value="{{ $estado }}" @selected($v('estado_conyugal') === $estado)>{{ $estado }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Solo aparece si el paciente es mujer y su estado conyugal lo permite (ver script) --}}
                <div class="col-md-4 d-none" id="bloque-apellido-casada">
                    <label class="form-label" for="apellido_casada">Apellido de casada</label>
                    <input name="apellido_casada" id="apellido_casada" class="form-control {{ $inv('apellido_casada') }}" value="{{ $v('apellido_casada') }}" disabled>
                    <div class="form-text">Solo si usa el apellido de su esposo.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ RESIDENCIA Y CONTACTO ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold">Residencia habitual y contacto</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Departamento</label>
                    <select name="departamento" id="departamento" class="form-select {{ $inv('departamento') }}" required>
                        <option value="">Seleccione…</option>
                        @foreach(config('his.departamentos') as $dep)
                            <option value="{{ $dep }}" @selected($v('departamento') === $dep)>{{ $dep }}</option>
                        @endforeach
                        <option value="EXTRANJERO" @selected($v('departamento') === 'EXTRANJERO')>EXTRANJERO</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> <span id="lbl-distrito">Distrito / Ciudad</span></label>
                    <input name="distrito" id="distrito" list="lista-distritos" class="form-control {{ $inv('distrito') }}" value="{{ $v('distrito') }}" required autocomplete="off">
                    <datalist id="lista-distritos"></datalist>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Barrio / Compañía</label>
                    <input name="barrio" id="barrio" class="form-control {{ $inv('barrio') }}" value="{{ $v('barrio') }}" required>
                    <div class="form-text">Si no está en la lista, escriba el nombre. Evite dejarlo vacío.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label d-block">Área</label>
                    @foreach(['Urbana', 'Rural'] as $area)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="area" id="area{{ $area }}" value="{{ $area }}" @checked($v('area') === $area)>
                            <label class="form-check-label" for="area{{ $area }}">{{ $area }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="col-md-5"><label class="form-label">Dirección (calle o camino)</label>
                    <input name="direccion" class="form-control" value="{{ $v('direccion') }}"></div>
                <div class="col-md-3"><label class="form-label">Número de casa</label>
                    <input name="numero_casa" class="form-control" value="{{ $v('numero_casa') }}"></div>
                <div class="col-md-6"><label class="form-label">Referencia</label>
                    <input name="referencia" class="form-control" placeholder="Ej.: frente a la escuela, portón azul" value="{{ $v('referencia') }}"></div>
                <div class="col-md-3"><label class="form-label">Sector</label>
                    <input name="sector" class="form-control" value="{{ $v('sector') }}"></div>
                <div class="col-md-3"><label class="form-label">Manzana</label>
                    <input name="manzana" class="form-control" value="{{ $v('manzana') }}"></div>
                <div class="col-md-6"><label class="form-label">Residencia ocasional</label>
                    <input name="residencia_ocasional" class="form-control" value="{{ $v('residencia_ocasional') }}"></div>

                <div class="col-md-4">
                    <label class="form-label"><span class="text-danger">*</span> Número de teléfono</label>
                    <input name="telefono" class="form-control {{ $inv('telefono') }}" value="{{ $v('telefono') }}" required>
                    <div class="form-text">Si no tiene, escriba {{ $esExtranjero ? '00000' : '0000' }}.</div>
                </div>
                <div class="col-md-4"><label class="form-label">Teléfono alternativo</label>
                    <input name="telefono_alternativo" class="form-control" value="{{ $v('telefono_alternativo') }}"></div>
                <div class="col-md-4"><label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control {{ $inv('email') }}" value="{{ $v('email') }}"></div>
            </div>
        </div>
    </div>

    {{-- ============ DATOS SOCIALES (opcionales) ============ --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold">Datos sociales <span class="text-muted fw-normal">(opcionales)</span></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Nivel educativo</label>
                    <select name="nivel_educativo" class="form-select"><option value="">—</option>
                        @foreach(config('his.nivel_educativo') as $x)<option @selected($v('nivel_educativo') === $x)>{{ $x }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Seguro médico</label>
                    <select name="seguro_medico" class="form-select"><option value="">—</option>
                        @foreach(config('his.seguros') as $x)<option @selected($v('seguro_medico') === $x)>{{ $x }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Situación laboral</label>
                    <select name="situacion_laboral" class="form-select"><option value="">—</option>
                        @foreach(config('his.situacion_laboral') as $x)<option @selected($v('situacion_laboral') === $x)>{{ $x }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Ocupación</label>
                    <input name="ocupacion" class="form-control" value="{{ $v('ocupacion') }}"></div>
                <div class="col-md-6"><label class="form-label">Profesión</label>
                    <input name="profesion" class="form-control" value="{{ $v('profesion') }}"></div>

                <div class="col-12">
                    <label class="form-label d-block">¿Viene referido?</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="viene_referido" id="ref1" value="1" @checked((string) old('viene_referido', 0) === '1')>
                        <label class="form-check-label" for="ref1">Sí</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="viene_referido" id="ref0" value="0" @checked((string) old('viene_referido', 0) !== '1')>
                        <label class="form-check-label" for="ref0">No</label>
                    </div>
                </div>
                <div id="bloque-referido" class="col-12 d-none">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label"><span class="text-danger">*</span> Región sanitaria</label>
                            <select name="referido_region" class="form-select {{ $inv('referido_region') }}"><option value="">Seleccione…</option>
                                @foreach(config('his.departamentos') as $x)<option @selected(old('referido_region') === $x)>{{ $x }}</option>@endforeach</select></div>
                        <div class="col-md-4"><label class="form-label"><span class="text-danger">*</span> Distrito</label>
                            <input name="referido_distrito" class="form-control {{ $inv('referido_distrito') }}" value="{{ old('referido_distrito') }}"></div>
                        <div class="col-md-4"><label class="form-label"><span class="text-danger">*</span> Establecimiento de origen</label>
                            <input name="referido_establecimiento" class="form-control {{ $inv('referido_establecimiento') }}" value="{{ old('referido_establecimiento') }}"></div>
                    </div>
                </div>

                {{-- Solo aparece si el paciente es menor de edad --}}
                <div id="bloque-acompanante" class="col-12 d-none">
                    <hr>
                    <h6 class="text-primary">Acompañante (paciente menor de edad)</h6>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Tipo de acompañante</label>
                            <select name="tipo_acompanante" class="form-select"><option value="">—</option>
                                @foreach(config('his.tipos_acompanante') as $x)<option @selected(old('tipo_acompanante') === $x)>{{ $x }}</option>@endforeach</select></div>
                        <div class="col-md-4"><label class="form-label">N° de cédula del acompañante</label>
                            <input name="cedula_acompanante" class="form-control" value="{{ old('cedula_acompanante') }}"></div>
                        <div class="col-md-4"><label class="form-label">Nombre y apellido</label>
                            <input name="nombre_acompanante" class="form-control" value="{{ old('nombre_acompanante') }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endunless

    <div class="d-flex gap-2">
        <button class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Guardar</button>
        <a href="{{ route('admision.index') }}" class="btn btn-outline-secondary btn-lg">Volver</a>
    </div>
</form>
@endsection

@push('scripts')
@unless($desc)
<script>
    const DISTRITOS = @json(config('his.distritos'));
    const PAISES = @json(config('his.paises'));          // país => nacionalidad
    const $ = id => document.getElementById(id);

    function llenarLista(id, valores) {
        $(id).innerHTML = valores.map(v => '<option value="' + v.replace(/"/g, '&quot;') + '">').join('');
    }

    // Edad calculada a partir de la fecha de nacimiento; los menores de 18 años quedan como "Menor" y se pide acompañante
    function calcularEdad() {
        const f = $('fecha_nacimiento').value;
        if (!f) { $('edad').value = ''; $('bloque-acompanante').classList.add('d-none'); return; }
        const n = new Date(f + 'T00:00:00'), h = new Date();
        let a = h.getFullYear() - n.getFullYear(), m = h.getMonth() - n.getMonth();
        if (h.getDate() < n.getDate()) m--;
        if (m < 0) { a--; m += 12; }
        $('edad').value = a + ' año(s) ' + m + ' mes(es)';
        $('bloque-acompanante').classList.toggle('d-none', a >= 18);
        if (a < 18 && !$('estado_conyugal').value) $('estado_conyugal').value = 'Menor';
        if (a >= 18 && $('estado_conyugal').value === 'Menor') $('estado_conyugal').value = '';
        aplicarApellidoCasada();   // el estado conyugal pudo cambiar solo (menor de edad)
    }

    // Nacido fuera de Paraguay: Departamento y Distrito = "No aplica", sin pueblo indígena, nacionalidad según el país
    function aplicarPais(cambioDelUsuario) {
        const pais = $('pais_nacimiento').value;
        const paraguay = pais === 'PARAGUAY';
        const dep = $('departamento_nacimiento'), dis = $('distrito_nacimiento'), pueblo = $('pueblo_indigena');
        if (!paraguay && pais) {
            dep.value = 'No aplica'; dis.value = 'No aplica'; pueblo.value = '';
        } else {
            if (dep.value === 'No aplica') dep.value = '';
            if (dis.value === 'No aplica') dis.value = '';
        }
        dep.disabled = !paraguay && !!pais; dis.readOnly = !paraguay && !!pais; pueblo.disabled = !paraguay && !!pais;
        if (cambioDelUsuario && PAISES[pais]) $('nacionalidad').value = PAISES[pais];
        llenarLista('lista-distritos-nac', paraguay ? (DISTRITOS[dep.value] || []) : []);
    }

    // Reside en el extranjero: Departamento "EXTRANJERO", el distrito es el país y el barrio no aplica
    function aplicarResidencia() {
        const dep = $('departamento').value, ext = dep === 'EXTRANJERO';
        $('lbl-distrito').textContent = ext ? 'País de residencia' : 'Distrito / Ciudad';
        llenarLista('lista-distritos', ext ? Object.keys(PAISES).filter(p => p !== 'PARAGUAY') : (DISTRITOS[dep] || []));
        if (ext) { $('barrio').value = 'No aplica'; }
        else if ($('barrio').value === 'No aplica') { $('barrio').value = ''; }
        $('barrio').readOnly = ext;
    }

    // Apellido de casada: solo si es mujer Y su estado conyugal es casada, divorciada, viuda o separada
    const CON_APELLIDO = @json(config('his.estados_con_apellido_casada'));
    function aplicarApellidoCasada() {
        const sexo = document.querySelector('input[name="sexo"]:checked')?.value;
        const aplica = sexo === 'F' && CON_APELLIDO.includes($('estado_conyugal').value);
        $('bloque-apellido-casada').classList.toggle('d-none', !aplica);
        $('apellido_casada').disabled = !aplica;
        if (!aplica) $('apellido_casada').value = '';
    }

    function aplicarReferido() {
        $('bloque-referido').classList.toggle('d-none', document.querySelector('input[name="viene_referido"]:checked')?.value !== '1');
    }

    $('fecha_nacimiento').addEventListener('change', calcularEdad);
    document.querySelectorAll('input[name="sexo"]').forEach(r => r.addEventListener('change', aplicarApellidoCasada));
    $('estado_conyugal').addEventListener('change', aplicarApellidoCasada);
    $('pais_nacimiento').addEventListener('change', () => aplicarPais(true));
    $('departamento_nacimiento').addEventListener('change', () => aplicarPais(false));
    $('departamento').addEventListener('change', aplicarResidencia);
    document.querySelectorAll('input[name="viene_referido"]').forEach(r => r.addEventListener('change', aplicarReferido));

    // Los campos bloqueados no se envían: el servidor completa "No aplica" por su cuenta
    calcularEdad(); aplicarPais(false); aplicarResidencia(); aplicarReferido(); aplicarApellidoCasada();
</script>
@endunless
@endpush

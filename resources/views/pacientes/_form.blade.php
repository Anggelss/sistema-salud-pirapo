@php
    $p = $paciente ?? null;

    // Campos de texto: [nombre, etiqueta, ancho, obligatorio, valor por defecto]
    $personales = [
        ['primer_nombre', 'Primer nombre', 'col-md-3', true, ''],
        ['segundo_nombre', 'Segundo nombre', 'col-md-3', false, ''],
        ['primer_apellido', 'Primer apellido', 'col-md-3', true, ''],
        ['segundo_apellido', 'Segundo apellido', 'col-md-3', false, ''],
    ];
    $domicilio = [
        ['nacionalidad', 'Nacionalidad', 'col-md-4', true, 'PARAGUAYA'],
        ['departamento', 'Departamento', 'col-md-4', true, 'ITAPÚA'],
        ['distrito', 'Distrito', 'col-md-4', true, 'PIRAPÓ'],
        ['barrio', 'Barrio o comunidad', 'col-md-4', false, ''],
        ['direccion', 'Dirección', 'col-md-4', false, ''],
        ['telefono', 'Teléfono', 'col-md-4', false, ''],
        ['seguro_medico', 'Seguro médico', 'col-md-4', false, ''],
    ];
@endphp
@csrf

<h6 class="text-primary border-bottom pb-1">Documento</h6>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">Tipo de documento *</label>
        <select name="tipo_documento" class="form-select" required>
            @foreach(['1' => 'Cédula de identidad', '2' => 'Pasaporte', '3' => 'No tiene'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('tipo_documento', $p->tipo_documento ?? '1') == $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Número de documento *</label>
        <input name="numero_documento" class="form-control @error('numero_documento') is-invalid @enderror"
               value="{{ old('numero_documento', $p->numero_documento ?? request('documento')) }}" required>
        @error('numero_documento')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h6 class="text-primary border-bottom pb-1">Datos personales</h6>
<div class="row g-3 mb-4">
    @foreach($personales as [$campo, $etiqueta, $ancho, $obligatorio, $defecto])
        <div class="{{ $ancho }}">
            <label class="form-label">{{ $etiqueta }} {{ $obligatorio ? '*' : '' }}</label>
            <input name="{{ $campo }}" class="form-control @error($campo) is-invalid @enderror"
                   value="{{ old($campo, $p->$campo ?? $defecto) }}" {{ $obligatorio ? 'required' : '' }}>
            @error($campo)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
    {{-- Solo aparece si el sexo elegido es Femenino --}}
    <div class="col-md-3 {{ old('sexo', $p->sexo ?? '') === 'F' ? '' : 'd-none' }}" id="bloque-apellido-casada">
        <label class="form-label">Apellido de casada</label>
        <input name="apellido_casada" class="form-control" value="{{ old('apellido_casada', $p->apellido_casada ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Fecha de nacimiento *</label>
        <input type="date" name="fecha_nacimiento" max="{{ today()->toDateString() }}"
               class="form-control @error('fecha_nacimiento') is-invalid @enderror"
               value="{{ old('fecha_nacimiento', $p?->fecha_nacimiento?->format('Y-m-d')) }}" required>
        @error('fecha_nacimiento')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Sexo *</label>
        <select name="sexo" class="form-select" required>
            <option value="">Seleccione…</option>
            @foreach(['M' => 'Masculino', 'F' => 'Femenino', 'I' => 'Indeterminado'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('sexo', $p->sexo ?? '') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
</div>

<h6 class="text-primary border-bottom pb-1">Domicilio y contacto</h6>
<div class="row g-3 mb-4">
    @foreach($domicilio as [$campo, $etiqueta, $ancho, $obligatorio, $defecto])
        <div class="{{ $ancho }}">
            <label class="form-label">{{ $etiqueta }} {{ $obligatorio ? '*' : '' }}</label>
            @if($campo === 'departamento')
                {{-- Lista cerrada: no se puede escribir un departamento que no existe --}}
                <select name="departamento" id="departamento" class="form-select @error('departamento') is-invalid @enderror" required>
                    <option value="">Seleccione…</option>
                    @foreach(array_merge(config('his.departamentos'), ['EXTRANJERO']) as $dep)
                        <option value="{{ $dep }}" @selected(old('departamento', $p->departamento ?? $defecto) === $dep)>{{ $dep }}</option>
                    @endforeach
                </select>
            @elseif($campo === 'distrito')
                {{-- Sugiere los distritos del departamento elegido; el servidor rechaza los que no existen --}}
                <input name="distrito" id="distrito" list="lista-distritos" autocomplete="off" class="form-control @error('distrito') is-invalid @enderror"
                       value="{{ old('distrito', $p->distrito ?? $defecto) }}" required>
                <datalist id="lista-distritos"></datalist>
            @else
                <input name="{{ $campo }}" class="form-control @error($campo) is-invalid @enderror"
                       value="{{ old($campo, $p->$campo ?? $defecto) }}" {{ $obligatorio ? 'required' : '' }}>
            @endif
            @error($campo)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
</div>

<div class="d-flex gap-2">
    <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
    <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>

@push('scripts')
<script>
    // Al elegir el departamento, el campo distrito sugiere solo los distritos de ese departamento
    const DISTRITOS = @json(config('his.distritos'));
    const PAISES = @json(array_keys(config('his.paises')));
    const selDep = document.getElementById('departamento');
    const lista = document.getElementById('lista-distritos');
    function cargarDistritos() {
        const items = selDep.value === 'EXTRANJERO' ? PAISES : (DISTRITOS[selDep.value] || []);
        lista.innerHTML = items.map(v => '<option value="' + v.replace(/"/g, '&quot;') + '">').join('');
    }
    selDep.addEventListener('change', cargarDistritos);
    cargarDistritos();

    // Apellido de casada: solo para el sexo Femenino
    const selSexo = document.querySelector('select[name="sexo"]');
    const bloqueCasada = document.getElementById('bloque-apellido-casada');
    function aplicarApellidoCasada() {
        const esMujer = selSexo.value === 'F';
        bloqueCasada.classList.toggle('d-none', !esMujer);
        bloqueCasada.querySelector('input').disabled = !esMujer;
        if (!esMujer) bloqueCasada.querySelector('input').value = '';
    }
    selSexo.addEventListener('change', aplicarApellidoCasada);
    aplicarApellidoCasada();
</script>
@endpush

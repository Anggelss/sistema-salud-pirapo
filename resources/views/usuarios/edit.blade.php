@extends('layouts.app')
@section('titulo', 'Accesos de ' . $usuario->name)

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><i class="bi bi-toggles"></i> Accesos de {{ $usuario->name }}</h1>
    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Volver a la lista</a>
</div>

<form method="POST" action="{{ route('usuarios.update', $usuario) }}">
    @csrf @method('PUT')

    {{-- 1) Datos del usuario --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">Datos del usuario</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Nombre completo *</label>
                    <input name="name" class="form-control" value="{{ old('name', $usuario->name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cédula *</label>
                    <input name="cedula" class="form-control" value="{{ old('cedula', $usuario->cedula) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nueva contraseña <span class="text-muted">(vacío = no cambiar)</span></label>
                    <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Rol</label>
                    <select name="rol" id="rol" class="form-select" {{ $esYo ? 'disabled' : '' }}>
                        @foreach(\App\Models\User::ROLES as $clave => $texto)
                            <option value="{{ $clave }}" @selected(old('rol', $usuario->rol) === $clave)>{{ $texto }}</option>
                        @endforeach
                    </select>
                    @if($esYo)<div class="form-text">No puede cambiar su propio rol ni desactivarse.</div>@endif
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch fs-5 mb-1">
                        <input class="form-check-input" type="checkbox" role="switch" name="activo" value="1" id="activo"
                               @checked(old('activo', $usuario->activo)) {{ $esYo ? 'disabled' : '' }}>
                        <label class="form-check-label fs-6" for="activo">Usuario activo</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2) Accesos --}}
    <div id="aviso-admin" class="alert alert-dark d-none">
        <i class="bi bi-shield-check"></i> El administrador tiene <b>acceso total</b> al sistema, no hace falta configurarlo.
    </div>

    <div id="bloque-accesos">
        <div class="card mb-3 border-primary">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="form-check form-switch fs-5 mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" name="personalizar" value="1" id="personalizar"
                           @checked(old('personalizar', is_array($usuario->accesos)))>
                    <label class="form-check-label fs-6 fw-semibold" for="personalizar">Personalizar los accesos de este usuario</label>
                </div>
                <div class="small text-muted" id="texto-modo"></div>
            </div>
        </div>

        <div class="row g-3" id="tarjetas">
            @foreach($grupos as $grupo => $permisos)
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header fw-semibold">{{ $grupo }}</div>
                        <div class="card-body">
                            @foreach($permisos as $p)
                                <div class="form-check form-switch fs-5 mb-3">
                                    <input class="form-check-input acceso" type="checkbox" role="switch" name="accesos[]"
                                           value="{{ $p['clave'] }}" id="acc-{{ str_replace('.', '-', $p['clave']) }}"
                                           data-requiere="{{ json_encode($dependencias[$p['clave']] ?? []) }}"
                                           @checked(in_array($p['clave'], old('accesos', $efectivos)))>
                                    <label class="form-check-label fs-6 fw-semibold" for="acc-{{ str_replace('.', '-', $p['clave']) }}">{{ $p['nombre'] }}</label>
                                    <div class="form-text mt-0">{{ $p['detalle'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="small text-muted mt-2"><i class="bi bi-info-circle"></i> Usuarios y Profesionales son exclusivos del administrador.</p>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar cambios</button>
        <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Accesos estándar de cada rol y la lista de cosas que dependen de otras
    const porRol = @json($porRol);
    const rol = document.getElementById('rol');
    const personalizar = document.getElementById('personalizar');
    const checks = document.querySelectorAll('input.acceso');
    const bloque = document.getElementById('bloque-accesos');
    const avisoAdmin = document.getElementById('aviso-admin');
    const tarjetas = document.getElementById('tarjetas');
    const textoModo = document.getElementById('texto-modo');

    function actualizar() {
        const esAdmin = rol.value === 'admin';
        bloque.classList.toggle('d-none', esAdmin);
        avisoAdmin.classList.toggle('d-none', !esAdmin);

        // Sin personalizar: se muestran (bloqueados) los accesos estándar del rol elegido
        if (!personalizar.checked) {
            const base = porRol[rol.value] || [];
            checks.forEach(c => c.checked = base.includes(c.value));
        }
        checks.forEach(c => c.disabled = !personalizar.checked);
        tarjetas.classList.toggle('opacity-50', !personalizar.checked);
        textoModo.textContent = personalizar.checked
            ? 'Active o desactive cada interruptor.'
            : 'Usa los accesos estándar del rol. Active "Personalizar" para cambiarlos.';
    }

    // Si se activa algo que necesita otra cosa, se activa también; si se apaga lo necesario, se apaga lo que depende
    checks.forEach(c => c.addEventListener('change', () => {
        const requiere = JSON.parse(c.dataset.requiere || '[]');
        if (c.checked) {
            requiere.forEach(k => { const o = document.querySelector('input.acceso[value="' + k + '"]'); if (o) o.checked = true; });
        } else {
            checks.forEach(d => { if ((JSON.parse(d.dataset.requiere || '[]')).includes(c.value)) d.checked = false; });
        }
    }));

    rol.addEventListener('change', actualizar);
    personalizar.addEventListener('change', actualizar);
    actualizar();
</script>
@endpush

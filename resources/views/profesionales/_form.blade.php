@php
    $p = $profesional ?? null;
    $diasMarcados = array_map('intval', old('dias', $p->dias ?? [1, 2, 3, 4, 5]));
@endphp
@csrf

<h6 class="text-primary border-bottom pb-1">Datos del profesional</h6>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="form-label">Nombre completo *</label>
        <input name="name" class="form-control" value="{{ old('name', $p->user->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Cédula (usuario) *</label>
        <input name="cedula" class="form-control" value="{{ old('cedula', $p->user->cedula ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Contraseña {{ $p ? '(vacío = no cambiar)' : '*' }}</label>
        <input type="password" name="password" class="form-control" minlength="6" {{ $p ? '' : 'required' }}>
    </div>
    <div class="col-md-4">
        <label class="form-label">Número de registro *</label>
        <input name="numero_registro" class="form-control" value="{{ old('numero_registro', $p->numero_registro ?? '') }}" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Servicio *</label>
        <select name="servicio" class="form-select" required>
            <option value="">Seleccione…</option>
            @foreach(\App\Models\Profesional::SERVICIOS as $s)
                <option value="{{ $s }}" @selected(old('servicio', $p->servicio ?? '') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Consultorio</label>
        <input name="consultorio" class="form-control" value="{{ old('consultorio', $p->consultorio ?? '') }}">
    </div>
</div>

<h6 class="text-primary border-bottom pb-1">Horario de atención</h6>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Hora de inicio *</label>
        <input type="time" name="hora_inicio" class="form-control" value="{{ old('hora_inicio', substr($p->hora_inicio ?? '07:00', 0, 5)) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Hora de fin *</label>
        <input type="time" name="hora_fin" class="form-control" value="{{ old('hora_fin', substr($p->hora_fin ?? '12:00', 0, 5)) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label d-block">Días de atención *</label>
        @foreach(\App\Models\Profesional::DIAS as $num => $nombre)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="{{ $num }}" id="dia{{ $num }}" @checked(in_array($num, $diasMarcados))>
                <label class="form-check-label" for="dia{{ $num }}">{{ mb_substr($nombre, 0, 3) }}</label>
            </div>
        @endforeach
    </div>
</div>

<div class="d-flex gap-2">
    <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
    <a href="{{ route('profesionales.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>

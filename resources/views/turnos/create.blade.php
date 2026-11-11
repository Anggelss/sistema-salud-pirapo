@extends('layouts.app')
@section('titulo', 'Nuevo turno')

@section('contenido')
<h1 class="h3 mb-3">Asignar turno</h1>

<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('turnos.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Paciente *</label>
                <select name="paciente_id" class="form-select" required>
                    <option value="">Seleccione…</option>
                    @foreach($pacientes as $p)
                        <option value="{{ $p->id }}" @selected(old('paciente_id', $paciente_id) == $p->id)>
                            {{ $p->nombre_completo }} — {{ $p->numero_documento }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Médico *</label>
                <select name="medico_id" id="medico_id" class="form-select" required>
                    <option value="">Seleccione…</option>
                    @foreach($medicos as $m)
                        <option value="{{ $m->id }}" @selected(old('medico_id') == $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha *</label>
                <input type="date" name="fecha" id="fecha" class="form-control" min="{{ today()->toDateString() }}" value="{{ old('fecha') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hora disponible *</label>
                <select name="hora" id="hora" class="form-select" required data-actual="{{ old('hora') }}">
                    <option value="">Elija médico y fecha</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Motivo</label>
                <input name="motivo" class="form-control" maxlength="255" value="{{ old('motivo') }}">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Guardar turno</button>
            <a href="{{ route('turnos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div></div>
@endsection

@push('scripts')
<script>
    // Cuando se elige médico y fecha, pide al servidor las horas libres y llena el desplegable.
    const medico = document.getElementById('medico_id');
    const fecha = document.getElementById('fecha');
    const hora = document.getElementById('hora');

    async function cargarHorarios() {
        if (!medico.value || !fecha.value) {
            hora.innerHTML = '<option value="">Elija médico y fecha</option>';
            return;
        }
        hora.innerHTML = '<option value="">Cargando…</option>';
        try {
            const url = "{{ route('turnos.horarios') }}?medico_id=" + medico.value + "&fecha=" + fecha.value;
            const respuesta = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const horas = await respuesta.json();

            if (horas.length === 0) {
                hora.innerHTML = '<option value="">Sin horarios libres ese día</option>';
                return;
            }
            hora.innerHTML = '<option value="">Seleccione…</option>' +
                horas.map(h => '<option value="' + h + '"' + (h === hora.dataset.actual ? ' selected' : '') + '>' + h + '</option>').join('');
        } catch (e) {
            hora.innerHTML = '<option value="">No se pudieron cargar los horarios</option>';
        }
    }

    medico.addEventListener('change', () => { hora.dataset.actual = ''; cargarHorarios(); });
    fecha.addEventListener('change', () => { hora.dataset.actual = ''; cargarHorarios(); });
    cargarHorarios();
</script>
@endpush

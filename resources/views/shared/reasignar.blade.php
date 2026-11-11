{{-- Modal "Re-Asignar profesional". Requiere: $atencion, $disponibles --}}
@php
    $turnoActual = $atencion->es_urgencia ? 'Guardia' : 'Mañana / Tarde / Noche';
@endphp

<div class="modal fade" id="modalReasignar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="POST" action="{{ route('atencion.reasignar', $atencion) }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-user-doctor me-2"></i>Profesionales habilitados hoy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    Tipo de atención: <strong>{{ $atencion->tipo_atencion }}</strong>
                    ({{ $atencion->es_urgencia ? 'grilla de Guardia' : 'turnos mañana, tarde o noche' }}).
                    Seleccione al profesional que atenderá al paciente.
                </p>

                @error('profesional_id')
                    <div class="alert alert-danger py-2">{{ $message }}</div>
                @enderror

                @if ($disponibles->isEmpty())
                    <div class="alert alert-warning mb-0">No hay profesionales habilitados hoy para este tipo de atención.</div>
                @else
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr><th></th><th>Profesional</th><th>Servicio</th><th>Turno</th><th>Horario</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($disponibles as $prof)
                                @foreach ($prof->horarios as $h)
                                    <tr>
                                        <td>
                                            <input class="form-check-input" type="radio" name="profesional_id"
                                                   value="{{ $prof->id }}" id="prof{{ $prof->id }}_{{ $h->id }}"
                                                   @checked((int) old('profesional_id', $atencion->profesional_id) === $prof->id)>
                                        </td>
                                        <td><label for="prof{{ $prof->id }}_{{ $h->id }}">{{ $prof->nombre }}</label></td>
                                        <td>{{ $prof->servicio }}</td>
                                        <td>{{ $h->turno }}</td>
                                        <td>{{ $h->rango }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button>
                <button type="submit" class="btn btn-primary" @disabled($disponibles->isEmpty())>
                    <i class="fa-solid fa-check me-1"></i> Confirmar
                </button>
            </div>
        </form>
    </div>
</div>

@if (session('abrir_reasignar') || $errors->has('profesional_id'))
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('modalReasignar')).show();
        });
    </script>
    @endpush
@endif

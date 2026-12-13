{{-- Ventana para dar de baja a un paciente. El registro NO se elimina: conserva todo su historial. --}}
<div class="modal fade" id="modalBaja" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="form-baja" action="{{ $accion ?? '' }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Dar de baja al paciente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="fw-semibold mb-2" id="baja-paciente">{{ $nombre ?? '' }}</p>
                    <div class="alert alert-warning py-2 small">
                        El registro <b>no se elimina</b>: el paciente queda dado de baja y conserva todo su historial.
                        Si fue un error, se puede reactivar.
                    </div>
                    <label class="form-label" for="motivo_baja">Motivo de la baja *</label>
                    <select name="motivo_baja" id="motivo_baja" class="form-select" required>
                        <option value="">Seleccione…</option>
                        @foreach(\App\Models\Paciente::MOTIVOS_BAJA as $motivo)
                            <option value="{{ $motivo }}">{{ $motivo }}</option>
                        @endforeach
                    </select>
                    <label class="form-label mt-3" for="observacion_baja">Observación (opcional)</label>
                    <textarea name="observacion_baja" id="observacion_baja" rows="2" maxlength="500" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button>
                    <button class="btn btn-danger">Dar de baja</button>
                </div>
            </form>
        </div>
    </div>
</div>

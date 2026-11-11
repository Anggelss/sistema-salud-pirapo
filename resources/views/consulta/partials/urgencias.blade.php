@if ($sinGuardia)
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-truck-medical"></i></div>
        <h5>Lista no disponible</h5>
        <p class="mb-0">Esta lista está habilitada solo para profesionales con horarios registrados en el turno de guardia.</p>
    </div>
@else
    <div class="alert alert-info py-2">
        <i class="fa-solid fa-circle-info me-1"></i>
        Pacientes de urgencia a quienes se les asignó nivel de urgencia (RAC) en la preconsulta.
    </div>
    @include('shared.lista_pacientes', ['modo' => 'urgencias', 'rutaLista' => 'consulta.urgencias'])
@endif

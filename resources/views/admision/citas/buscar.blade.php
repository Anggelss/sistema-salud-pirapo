<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Criterios de Búsqueda</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard') }}" method="GET">
            <input type="hidden" name="vista" value="buscar">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nro_documento">Nro. de Documento (C.I.)</label>
                        <input type="text" name="nro_documento" class="form-control" placeholder="Ingrese Cédula..." value="{{ request('nro_documento') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="fecha">Fecha de Cita</label>
                        <input type="date" name="fecha" class="form-control" value="{{ request('fecha') }}">
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-group w-100">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search mr-1"></i> Buscar
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <hr>

        <!-- Tabla de Resultados -->
        <div class="table-responsive mt-3">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Paciente</th>
                        <th>Profesional</th>
                        <th>Especialidad</th>
                        <th>Fecha y Hora</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Ejemplo de estructura vacía o datos reales --}}
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Utilice los filtros superiores para buscar citas o pacientes registrados.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
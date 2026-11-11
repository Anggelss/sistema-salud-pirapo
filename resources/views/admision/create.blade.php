@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Registrar Nueva Admisión</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Formulario de Admisión de Paciente</h3>
                </div>
                
                <form action="{{ route('admision.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Selección de Paciente -->
                        <div class="form-group">
                            <label for="paciente_id">Paciente</label>
                            <select name="paciente_id" id="paciente_id" class="form-control select2" required>
                                <option value="">-- Seleccione un Paciente ----</option>
                                @foreach($pacientes as $p)
                                    <option value="{{ $p->id }}" {{ isset($paciente) && $paciente->id == $p->id ? 'selected' : '' }}>
                                        {{ $p->nro_documento }} - {{ $p->nombre }} {{ $p->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tipo de Atención -->
                        <div class="form-group">
                            <label for="tipo_atencion">Tipo de Atención</label>
                            <select name="tipo_atencion" id="tipo_atencion" class="form-control" required>
                                <option value="Consulta General">Consulta General</option>
                                <option value="Urgencia">Urgencia</option>
                                <option value="Programa Especial">Programa Especial</option>
                            </select>
                        </div>

                        <!-- Motivo de Consulta -->
                        <div class="form-group">
                            <label for="motivo_consulta">Motivo de Consulta</label>
                            <input type="text" name="motivo_consulta" id="motivo_consulta" class="form-control" placeholder="Ej: Control general, fiebre, dolor abdominal..." required>
                        </div>

                        <!-- Observaciones -->
                        <div class="form-group">
                            <label for="observaciones">Observaciones (Opcional)</label>
                            <textarea name="observaciones" id="observaciones" class="form-control" rows="3" placeholder="Detalles adicionales..."></textarea>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Guardar Admisión</button>
                        <a href="{{ route('admision.index') }}" class="btn btn-default">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
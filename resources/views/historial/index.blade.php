@extends('layouts.app') <!-- O el layout principal que utilices -->

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Historial de Actividades</h1>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Detalles</th>
                        <th>Fecha y Hora</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($historiales as $h)
                    <tr>
                        <td>{{ $h->id }}</td>
                        <td>{{ $h->user->name ?? 'Sistema' }}</td>
                        <td>{{ $h->accion }}</td>
                        <td>{{ $h->detalles }}</td>
                        <td>{{ $h->created_at }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay registros en el historial.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            {{ $historiales->links() }}
        </div>
    </div>
</div>
@endsection
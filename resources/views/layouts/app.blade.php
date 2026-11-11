<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'PY HIS') - Centro de Salud Pirapó Puerto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

@php $u = auth()->user(); @endphp

{{-- Barra superior: el menú muestra solo lo que cada rol puede usar --}}
<nav class="navbar navbar-expand-xl navbar-dark bg-primary mb-4 d-print-none">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="bi bi-hospital"></i> PY HIS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Inicio</a></li>

                @if($u->puede('admision', 'enfermeria', 'medico'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pacientes.*') ? 'active' : '' }}" href="{{ route('pacientes.index') }}">Pacientes</a></li>
                @endif
                @if($u->puede('admision', 'medico'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('turnos.*') ? 'active' : '' }}" href="{{ route('turnos.index') }}">Turnos</a></li>
                @endif
                @if($u->puede('admision', 'enfermeria', 'medico'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('horarios.*') ? 'active' : '' }}" href="{{ route('horarios.index') }}">Horario de Profesionales</a></li>
                @endif
                @if($u->rol === 'admin')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profesionales.*') ? 'active' : '' }}" href="{{ route('profesionales.index') }}">Profesionales</a></li>
                @endif
                @if($u->puede('admision'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admision.*') ? 'active' : '' }}" href="{{ route('admision.index') }}">1. Admisión</a></li>
                @endif
                @if($u->puede('enfermeria'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('preconsulta.*') ? 'active' : '' }}" href="{{ route('preconsulta.index') }}">2. Preconsulta</a></li>
                @endif
                @if($u->puede('medico'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('consulta.*') ? 'active' : '' }}" href="{{ route('consulta.index') }}">3. Consulta</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.index') }}">Reportes</a></li>
                @endif
            </ul>

            <div class="d-flex align-items-center text-white gap-3">
                <span class="small"><i class="bi bi-person-circle"></i> {{ $u->name }}
                    <span class="badge text-bg-light">{{ $u->rol_texto }}</span></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Salir</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <b>Revise los datos:</b>
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('contenido')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

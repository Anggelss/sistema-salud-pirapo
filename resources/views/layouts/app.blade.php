<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'PY HIS') - Centro de Salud Pirapó Puerto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Tema visual del sistema (colores, tipografía y efectos); el número evita que el navegador use una copia vieja --}}
    <link href="{{ asset('css/tema.css') }}?v={{ @filemtime(public_path('css/tema.css')) }}" rel="stylesheet">
    <meta name="theme-color" content="#123040">
</head>
<body class="bg-body-tertiary">

@php $u = auth()->user(); @endphp

{{-- Barra superior: el menú muestra solo lo que cada rol puede usar --}}
<nav class="navbar navbar-expand-xl navbar-dark barra-principal mb-4 d-print-none">
    <div class="container-fluid px-lg-4">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="bi bi-hospital"></i> PY HIS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Inicio</a></li>

                {{-- Cada opción aparece solo si el administrador le dio ese acceso al usuario --}}
                @if($u->tiene('pacientes.ver'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pacientes.*') ? 'active' : '' }}" href="{{ route('pacientes.index') }}">Pacientes</a></li>
                @endif
                @if($u->tiene('turnos.ver'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('turnos.*') ? 'active' : '' }}" href="{{ route('turnos.index') }}">Turnos</a></li>
                @endif
                @if($u->tiene('horarios.ver'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('horarios.*') ? 'active' : '' }}" href="{{ route('horarios.index') }}">Horario de Profesionales</a></li>
                @endif
                @if($u->tiene('admision.usar'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admision.*') ? 'active' : '' }}" href="{{ route('admision.index') }}">1. Admisión</a></li>
                @endif
                @if($u->tiene('preconsulta.usar'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('preconsulta.*') ? 'active' : '' }}" href="{{ route('preconsulta.index') }}">2. Preconsulta</a></li>
                @endif
                @if($u->tiene('consulta.usar'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('consulta.*') ? 'active' : '' }}" href="{{ route('consulta.index') }}">3. Consulta</a></li>
                @endif
                @if($u->tiene('reportes.ver'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.index') }}">Reportes</a></li>
                @endif
                @if($u->rol === 'admin')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('profesionales.*', 'usuarios.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Administración</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('usuarios.index') }}"><i class="bi bi-shield-lock"></i> Usuarios y accesos</a></li>
                            <li><a class="dropdown-item" href="{{ route('profesionales.index') }}"><i class="bi bi-person-badge"></i> Profesionales y horarios</a></li>
                        </ul>
                    </li>
                @endif
            </ul>

            {{-- Usuario: nombre, rol y cierre de sesión en un solo menú --}}
            <div class="dropdown mt-2 mt-xl-0 ms-xl-3">
                <button class="btn btn-usuario dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> {{ $u->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="px-3 py-2">
                        <div class="fw-semibold">{{ $u->name }}</div>
                        <div class="small text-muted">{{ $u->rol_texto }}</div>
                        <div class="small text-muted">Cédula {{ $u->cedula }}</div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Salir</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    {{-- Botón para volver a la página principal desde cualquier módulo --}}
    @unless(request()->routeIs('dashboard'))
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm btn-volver mb-3 d-print-none">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    @endunless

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

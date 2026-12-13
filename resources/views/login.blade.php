<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar - PY HIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}?v={{ @filemtime(public_path('css/tema.css')) }}" rel="stylesheet">
    <meta name="theme-color" content="#123040">
</head>
<body class="login-fondo">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow border-0 rounded-4" style="max-width: 400px; width: 100%;">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <i class="bi bi-hospital text-primary display-3"></i>
                <h1 class="h4 fw-bold text-primary mt-2 mb-0">PY HIS</h1>
                <p class="text-muted small mb-0">Centro de Salud Pirapó Puerto</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="input-group mb-3">
                    <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                    <input type="text" name="cedula" value="{{ old('cedula') }}" class="form-control"
                           placeholder="Número de cédula" required autofocus>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="recordar" id="recordar">
                    <label class="form-check-label small" for="recordar">Recordarme en este equipo</label>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary btn-lg fs-6">Ingresar</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php

use App\Http\Controllers\AdmisionController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HorarioProfesionalController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\PreconsultaController;
use App\Http\Controllers\ProfesionalController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TurnoController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FLUJO DEL SISTEMA
|--------------------------------------------------------------------------
|  Paciente -> (Turno opcional) -> ADMISIÓN -> PRECONSULTA -> CONSULTA -> Reportes
|
|  Quién entra a cada módulo (el "admin" entra a todos):
|    admision   : pacientes, turnos, admisión, horario de profesionales
|    enfermeria : pacientes (solo ver), preconsulta
|    medico     : pacientes (solo ver), turnos (solo los suyos), consulta, reportes
*/

Route::redirect('/', '/dashboard');

// ---------- Acceso ----------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------- Todo lo demás requiere haber iniciado sesión ----------
Route::middleware('auth')->group(function () {

    // Atajo para escribir menos: rol('admision,medico') => middleware de roles
    $rol = fn (string $roles) => RoleMiddleware::class . ':' . $roles;

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- PACIENTES ---
    Route::middleware($rol('admision'))->group(function () {
        Route::resource('pacientes', PacienteController::class)->only(['create', 'store', 'edit', 'update']);
    });
    Route::delete('pacientes/{paciente}', [PacienteController::class, 'destroy'])
        ->middleware($rol('admin'))->name('pacientes.destroy');
    Route::middleware($rol('admision,enfermeria,medico'))->group(function () {
        Route::resource('pacientes', PacienteController::class)->only(['index', 'show']);
    });

    // --- TURNOS ---
    Route::middleware($rol('admision'))->group(function () {
        Route::get('turnos/crear', [TurnoController::class, 'create'])->name('turnos.create');
        Route::get('turnos/horarios', [TurnoController::class, 'horarios'])->name('turnos.horarios');
        Route::post('turnos', [TurnoController::class, 'store'])->name('turnos.store');
        Route::patch('turnos/{turno}/cancelar', [TurnoController::class, 'cancelar'])->name('turnos.cancelar');
    });
    Route::get('turnos', [TurnoController::class, 'index'])
        ->middleware($rol('admision,medico'))->name('turnos.index');

    // --- HORARIO DE PROFESIONALES (lo ven todos los roles) ---
    Route::get('/horario-profesionales', [HorarioProfesionalController::class, 'index'])
        ->middleware($rol('admision,enfermeria,medico'))->name('horarios.index');

    // --- PROFESIONALES: alta, horario y permisos (solo administrador) ---
    Route::middleware($rol('admin'))->group(function () {
        Route::resource('profesionales', ProfesionalController::class)
            ->parameters(['profesionales' => 'profesional'])->except('show');
        Route::post('profesionales/{profesional}/permisos', [ProfesionalController::class, 'agregarPermiso'])->name('profesionales.permisos.store');
        Route::delete('permisos/{permiso}', [ProfesionalController::class, 'quitarPermiso'])->name('permisos.destroy');
    });

    // --- 1) ADMISIÓN ---
    Route::middleware($rol('admision'))->group(function () {
        Route::get('/admision', [AdmisionController::class, 'index'])->name('admision.index');
        Route::post('/admision', [AdmisionController::class, 'store'])->name('admision.store');
    });

    // --- 2) PRECONSULTA (signos vitales) ---
    Route::middleware($rol('enfermeria'))->group(function () {
        Route::get('/preconsulta', [PreconsultaController::class, 'index'])->name('preconsulta.index');
        Route::get('/preconsulta/{atencion}/editar', [PreconsultaController::class, 'edit'])->name('preconsulta.edit');
        Route::put('/preconsulta/{atencion}', [PreconsultaController::class, 'update'])->name('preconsulta.update');
    });

    // --- 3) CONSULTA MÉDICA ---
    Route::middleware($rol('medico'))->group(function () {
        Route::get('/consulta', [ConsultaController::class, 'index'])->name('consulta.index');
        Route::get('/consulta/{atencion}/atender', [ConsultaController::class, 'edit'])->name('consulta.edit');
        Route::put('/consulta/{atencion}', [ConsultaController::class, 'update'])->name('consulta.update');
    });
    Route::get('/consulta/{atencion}', [ConsultaController::class, 'show'])
        ->middleware($rol('medico,enfermeria'))->name('consulta.show');

    // --- REPORTES ---
    Route::get('/reportes', [ReporteController::class, 'index'])
        ->middleware($rol('medico'))->name('reportes.index');
});

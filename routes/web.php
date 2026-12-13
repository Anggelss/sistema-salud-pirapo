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
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\MayusculasEnDatos;
use App\Http\Middleware\PermisoMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\UsuarioActivo;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FLUJO DEL SISTEMA
|--------------------------------------------------------------------------
|  Paciente -> (Turno opcional) -> ADMISIÓN -> PRECONSULTA -> CONSULTA -> Reportes
|
|  Quién entra a cada módulo lo decide el administrador en "Usuarios y accesos"
|  (config/accesos.php define los accesos estándar de cada rol).
*/

Route::redirect('/', '/dashboard');

// ---------- Acceso ----------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------- Todo lo demás requiere haber iniciado sesión ----------
Route::middleware(['auth', UsuarioActivo::class, MayusculasEnDatos::class])->group(function () {

    // Atajos:  $acceso('pacientes.ver')  => hace falta ese acceso (o cualquiera de los listados)
    //          $admin                    => zona solo para el administrador
    $acceso = fn (string $claves) => PermisoMiddleware::class . ':' . $claves;
    $admin = RoleMiddleware::class . ':admin';

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- PACIENTES ---
    Route::middleware($acceso('pacientes.editar'))->group(function () {
        Route::resource('pacientes', PacienteController::class)->only(['create', 'store', 'edit', 'update']);
    });
    // Un paciente nunca se elimina: se da de baja (y se puede reactivar)
    Route::middleware($acceso('pacientes.eliminar'))->group(function () {
        Route::post('pacientes/{paciente}/baja', [PacienteController::class, 'baja'])->name('pacientes.baja');
        Route::post('pacientes/{paciente}/reactivar', [PacienteController::class, 'reactivar'])->name('pacientes.reactivar');
    });
    Route::middleware($acceso('pacientes.ver'))->group(function () {
        Route::resource('pacientes', PacienteController::class)->only(['index', 'show']);
    });

    // --- TURNOS ---
    Route::middleware($acceso('turnos.gestionar'))->group(function () {
        Route::get('turnos/crear', [TurnoController::class, 'create'])->name('turnos.create');
        Route::get('turnos/horarios', [TurnoController::class, 'horarios'])->name('turnos.horarios');
        Route::post('turnos', [TurnoController::class, 'store'])->name('turnos.store');
        Route::patch('turnos/{turno}/cancelar', [TurnoController::class, 'cancelar'])->name('turnos.cancelar');
    });
    Route::get('turnos', [TurnoController::class, 'index'])
        ->middleware($acceso('turnos.ver'))->name('turnos.index');

    // --- HORARIO DE PROFESIONALES ---
    Route::get('/horario-profesionales', [HorarioProfesionalController::class, 'index'])
        ->middleware($acceso('horarios.ver'))->name('horarios.index');

    // --- PROFESIONALES: alta, horario y permisos (solo administrador) ---
    Route::middleware($admin)->group(function () {
        Route::resource('profesionales', ProfesionalController::class)
            ->parameters(['profesionales' => 'profesional'])->except('show');
        Route::post('profesionales/{profesional}/permisos', [ProfesionalController::class, 'agregarPermiso'])->name('profesionales.permisos.store');
        Route::delete('permisos/{permiso}', [ProfesionalController::class, 'quitarPermiso'])->name('permisos.destroy');
    });

    // --- USUARIOS Y ACCESOS (solo administrador) ---
    Route::middleware($admin)->group(function () {
        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])->except(['show', 'destroy']);
    });

    // --- 1) ADMISIÓN ---
    Route::middleware($acceso('admision.usar'))->group(function () {
        Route::get('/admision', [AdmisionController::class, 'index'])->name('admision.index');
        Route::get('/admision/buscar', [AdmisionController::class, 'buscar'])->name('admision.buscar');
        Route::get('/admision/nuevo', [AdmisionController::class, 'nuevo'])->name('admision.nuevo');
        Route::get('/admision/{paciente}/editar', [AdmisionController::class, 'editar'])->name('admision.editar');
        Route::post('/admision/guardar', [AdmisionController::class, 'guardar'])->name('admision.guardar');
        Route::get('/admision/{paciente}/asignar', [AdmisionController::class, 'asignar'])->name('admision.asignar');
        Route::post('/admision/{paciente}/confirmar', [AdmisionController::class, 'confirmar'])->name('admision.confirmar');
        Route::post('/admision/atencion/{atencion}/cancelar', [AdmisionController::class, 'cancelar'])->name('admision.cancelar');
    });

    // --- 2) PRECONSULTA (signos vitales) ---
    Route::middleware($acceso('preconsulta.usar'))->group(function () {
        Route::get('/preconsulta', [PreconsultaController::class, 'index'])->name('preconsulta.index');
        Route::get('/preconsulta/{atencion}/editar', [PreconsultaController::class, 'edit'])->name('preconsulta.edit');
        Route::put('/preconsulta/{atencion}', [PreconsultaController::class, 'update'])->name('preconsulta.update');
    });

    // --- 3) CONSULTA MÉDICA ---
    Route::middleware($acceso('consulta.usar'))->group(function () {
        Route::get('/consulta', [ConsultaController::class, 'index'])->name('consulta.index');
        Route::get('/consulta/{atencion}/atender', [ConsultaController::class, 'edit'])->name('consulta.edit');
        Route::put('/consulta/{atencion}', [ConsultaController::class, 'update'])->name('consulta.update');
    });
    Route::get('/consulta/{atencion}', [ConsultaController::class, 'show'])
        ->middleware($acceso('historial.ver,consulta.usar'))->name('consulta.show');

    // --- REPORTES ---
    Route::get('/reportes', [ReporteController::class, 'index'])
        ->middleware($acceso('reportes.ver'))->name('reportes.index');
});

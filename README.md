# Salud PY — Centro de Salud Pirapó Puerto

Sistema en **Laravel 12 + Bootstrap 5** para gestionar turnos, admisión, preconsulta, consulta médica y reportes.

## El flujo (lo único que hay que entender)

```
Paciente ──► (Turno, opcional) ──► 1. ADMISIÓN ──► 2. PRECONSULTA ──► 3. CONSULTA ──► Reportes
                                   registra la       enfermería toma     el médico
                                   llegada           signos vitales      diagnostica
```

Cada visita del paciente es una **atención** (tabla `atenciones`) con un estado:

| Estado | Significa | Quién la ve |
|---|---|---|
| `A` | Admitido, espera signos vitales | Enfermería (Preconsulta) |
| `P` | Signos vitales listos, espera al médico | Médico (Consulta) |
| `C` | Consulta terminada | Historial y Reportes |

## Horario de Profesionales

Menú **Horario de Profesionales** (y tarjeta en Inicio). Muestra solo el día en curso, dividido en *Turno Mañana* (inicio antes de las 12:00) y *Turno Tarde*, con filtro por servicio e impresión:

- **Cantidad de pacientes:** admitidos hoy con ese profesional.
- **Pacientes agendados:** turnos de hoy todavía sin admitir.
- Si el profesional está de permiso, aparece en rojo debajo de su nombre: *"El profesional se encuentra de permiso desde AAAA-MM-DD HH:MM hasta AAAA-MM-DD HH:MM."*
- En **Admisión** se puede elegir el profesional; si está de permiso en ese momento, el sistema no deja admitir.
- El administrador carga profesionales, horarios, consultorios y permisos en el menú **Profesionales**.

## Quién entra a qué

| Rol | Pacientes | Turnos | Admisión | Preconsulta | Consulta | Reportes |
|---|---|---|---|---|---|---|
| Administrador | todo | todo | sí | sí | sí | sí |
| Admisión | crear/editar | crear/cancelar | sí | – | – | – |
| Enfermería | solo ver | – | – | sí | solo ver | – |
| Médico | solo ver | solo los suyos | – | – | sí | sí |

## Usuarios de prueba (contraseña de todos: `CentroSalud2025`)

| Cédula | Rol |
|---|---|
| 1234567 | Administrador |
| 2345678 | Admisión |
| 3456789 | Enfermería |
| 4567890 | Médico (Dra. Laura Gómez) |
| 5678901 | Médico (Dr. Carlos Benítez) |

## Instalación con Docker (Laravel Sail)

Requisito: Docker Desktop encendido. Desde PowerShell, dentro de esta carpeta:

```powershell
# 1) Instalar dependencias (usa un contenedor, no hace falta PHP ni Composer en Windows)
docker run --rm -v "${PWD}:/app" -w /app composer:2 composer install --ignore-platform-reqs --no-interaction

# 2) Construir y levantar los contenedores (la primera vez tarda unos minutos)
docker compose up -d --build

# 3) Esperar ~20 segundos a que MySQL arranque y crear las tablas con datos de ejemplo
docker compose exec laravel.test php artisan migrate:fresh --seed
```

Abrir **http://localhost:8000**.

Comandos útiles:

| Para | Comando |
|---|---|
| Apagar | `docker compose down` |
| Encender de nuevo | `docker compose up -d` |
| Ver errores | `docker compose logs -f laravel.test` o `storage/logs/laravel.log` |
| Cualquier comando artisan | `docker compose exec laravel.test php artisan ...` |
| Borrar también la base de datos | `docker compose down -v` |

Datos de la base (ya configurados en `.env`): host `mysql`, base `saludpy`, usuario `root`, contraseña `secret`.
Desde un cliente externo (DBeaver, etc.): `127.0.0.1`, puerto `3307`.

`migrate:fresh` borra todas las tablas y las crea de nuevo. Úselo solo mientras no haya datos reales.

## Mapa de archivos

```
routes/web.php                      todas las rutas, con quién puede entrar a cada una
app/Http/Controllers/
    LoginController                 inicio de sesión con cédula
    DashboardController             pantalla de inicio
    PacienteController              alta, edición, búsqueda y ficha del paciente
    TurnoController                 turnos y horarios libres (AJAX)
    AdmisionController              buscar paciente y admitirlo
    PreconsultaController           signos vitales
    ConsultaController              diagnóstico CIE-10 y cierre de la atención
    ReporteController               producción por fechas
app/Http/Middleware/RoleMiddleware  control de roles
app/Http/Requests/PacienteRequest   validación del formulario de paciente
app/Models/                         User, Paciente, Turno, Atencion, Preconsulta, Consulta
database/migrations/                tablas
database/seeders/DatabaseSeeder     usuarios y datos de ejemplo
resources/views/                    una carpeta por módulo + layouts/app.blade.php (menú)
lang/es/validation.php              mensajes de error en español
```

## Qué se corrigió respecto al proyecto anterior
- Los controladores y vistas usaban `cedula`/`nombres` pero las tablas tenían `numero_documento`/`primer_nombre`: ahora todo usa los mismos nombres.
- El modelo `Consulta` apuntaba a la tabla `atenciones`; ahora a `consultas`.
- Preconsulta, Consulta y Reportes ahora guardan y muestran datos reales.
- Se quitó la mezcla de AdminLTE (Bootstrap 4) con Bootstrap 5: todo es Bootstrap 5.
- Se quitó `login.js`, que comparaba la contraseña en el navegador.
- Se dejó el `.env` listo para Docker (host `mysql`) y la zona horaria en America/Asuncion.
- Se agregaron los **turnos** con horarios libres, la ficha con historial y los roles.

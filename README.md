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

## Admisión (según el Manual de Usuario HIS Ambulatoria)

Flujo: **Buscar → Admisión: Editar → Asignar profesional → Confirmar**.

**1. Buscar.** Se elige el tipo de documento y solo aparecen los campos que corresponden:

| Opción | Qué se pide | Qué pasa |
|---|---|---|
| 1. Cédula de identidad | Número | Si ya existe se abre para editar; si no, se abre vacío |
| 2. Pasaporte / Extranjero | Número | Igual que la cédula |
| 3. No tiene documento | Nombre, apellido y fecha de nacimiento | Genera el código provisorio (iniciales + fecha de nacimiento + código del establecimiento, ej. `MP01012026_1824`) y muestra **Editar** si ya existe o **Agregar** si no |
| 3. No tiene → Paciente desconocido | Año de nacimiento (aproximado) | Código `PP` + día y mes de hoy + año + código del establecimiento (ej. `PP12021985_1824`) |

**2. Admisión: Editar.** El formulario cambia según el caso y lo indica arriba con un aviso de color:

| Caso | Particularidades |
|---|---|
| Cédula | Formulario completo. (En el manual los datos básicos vienen de la Policía Nacional; aquí se escriben a mano.) |
| Extranjero | Se elige el país de nacimiento: si no es Paraguay, Departamento y Distrito de nacimiento pasan a *No aplica*, la nacionalidad se completa sola y Pueblo indígena se bloquea. Puede residir en el extranjero: Departamento *EXTRANJERO*, el distrito es el país y el barrio es *No aplica*. |
| Sin documento (conocido) | Nombre, apellido y fecha de nacimiento ya vienen de la búsqueda (bloqueados). Falta el sexo y los obligatorios. |
| Sin documento (desconocido) | Formulario mínimo: solo el sexo y el tipo de atención. El resto se completa solo (*No aplica* / *NN*). |

Obligatorios (*): tipo de atención, nombre y apellido, sexo, fecha de nacimiento, país de nacimiento (y departamento y distrito si es Paraguay), nacionalidad, estado conyugal, residencia (departamento, distrito/ciudad y barrio) y teléfono (si no tiene, 0000). La edad se calcula sola; los menores de 18 años quedan como *Menor* y se habilita el acompañante. Opcionales: protección de privacidad (genera un código como `RNGD0401`), pueblo indígena, dirección, número de casa, referencia, sector, manzana, residencia ocasional, teléfono alternativo, correo, nivel educativo, seguro médico, situación laboral, ocupación, profesión y ¿viene referido?
Mensajes: *"Éxito. OK, PACIENTE DATOS GUARDADOS"* y, si falta algo, *"Favor completar el siguiente campo obligatorio: …"* (el campo se marca en rojo).

**3. Asignar profesional ("Ver horarios").** Si el tipo de atención es *Urgencia* se muestra la grilla de **Guardia**; para los demás, los profesionales de turno **Mañana, Tarde o Noche** que atienden hoy. Un profesional de permiso aparece bloqueado y con el aviso en rojo.
**4. Confirmar.** Mensaje *"Éxito. OK, ADMISIÓN DATOS GUARDADOS"*: el paciente pasa a Preconsulta y Consulta del profesional, con su número de orden del día.

Las listas (estado conyugal, pueblos indígenas, seguros, países, departamentos y sugerencias de distritos) están en `config/his.php`.

## Horario de Profesionales

Menú **Horario de Profesionales** (y tarjeta en Inicio). Muestra solo el día en curso, dividido en *Turno Mañana* (inicio antes de las 12:00) y *Turno Tarde*, con filtro por servicio e impresión:

- **Cantidad de pacientes:** admitidos hoy con ese profesional.
- **Pacientes agendados:** turnos de hoy todavía sin admitir.
- Si el profesional está de permiso, aparece en rojo debajo de su nombre: *"El profesional se encuentra de permiso desde AAAA-MM-DD HH:MM hasta AAAA-MM-DD HH:MM."*
- En **Admisión** se puede elegir el profesional; si está de permiso en ese momento, el sistema no deja admitir.
- El administrador carga profesionales, horarios, consultorios y permisos en el menú **Profesionales**.

## Calidad de los datos (auditoría)

**Ortografía y catálogos.** Lo que se escribe tiene que existir y estar bien escrito:
- **Departamento y distrito:** el distrito debe pertenecer al departamento elegido (catálogo completo en `config/his.php`). Si se escribe sin tilde o en minúscula se corrige solo (`pirapo` → **PIRAPÓ**); si no existe se rechaza con una sugerencia (`pirapopo` → *«PIRAPOPO» no es un distrito de ITAPÚA. ¿Quiso decir PIRAPÓ?*). Lo mismo para el lugar de nacimiento y el establecimiento de origen. Si falta algún distrito en el catálogo, se agrega en ese archivo.
- **Nombres y apellidos:** solo letras (con tildes), espacios, punto, apóstrofe y guion; sin números ni símbolos y sin una misma letra tres veces seguidas (`JUAAAN`).
- **Cédula:** solo números (4 a 10 dígitos). **Pasaporte:** letras y números. **Teléfono:** números, espacios y + - ( ).
- **Barrio, dirección, referencia, ocupación, motivo…:** letras, números y signos de puntuación comunes.
- País, nacionalidad, estado conyugal, pueblo indígena y demás listas: solo valores de la lista.
Las reglas están en `app/Rules/` y se aplican en Admisión, Pacientes, Turnos, Profesionales y Usuarios.

**Todo en MAYÚSCULAS.** El sistema guarda en mayúsculas los campos de texto listados en `config/mayusculas.php` (nombres, domicilio, motivos, diagnósticos, indicaciones…) sin importar cómo se escriban, y también los muestra así. No se tocan el correo, las contraseñas ni las listas con valores fijos. Los datos que ya estaban cargados se pasaron a mayúsculas con la migración.

## Baja de pacientes y cancelación de atenciones

- **Un paciente nunca se elimina.** El botón *Eliminar* se reemplazó por **Dar de baja**: se elige el motivo (fallecimiento, traslado, registro duplicado u otro) y queda la fecha y quién lo hizo. El historial se conserva y se puede consultar. Un paciente dado de baja no se puede admitir ni recibir turnos; con **Reactivar** vuelve a estar activo. No se puede dar de baja a alguien con una atención en curso. Además, el sistema impide borrar un paciente aunque se intente desde el código. El acceso se configura en *Usuarios y accesos* como **Dar de baja pacientes**.
- **Si el paciente no vino:** en Admisión, en *Admitidos hoy*, el botón **Cancelar** pide el motivo (no se presentó, se retiró antes de ser atendido, cancelado por el paciente, error de admisión). La atención sale de las listas de Preconsulta y Consulta y queda registrada como *Cancelada (no vino)*.

## Usuarios y accesos (el administrador decide quién ve qué)

Menú **Administración → Usuarios y accesos** (solo administrador):

- **Nuevo usuario:** nombre, cédula, contraseña y un rol como punto de partida.
- **Configurar:** cada acceso es un interruptor. Con *Personalizar los accesos* apagado, el usuario usa los accesos estándar de su rol; al encenderlo, el administrador activa o desactiva cada cosa.
- **Usuario activo:** si se desactiva, no puede ingresar (y si estaba conectado, se le cierra la sesión).
- Si se activa algo que necesita otra cosa (ej. *editar pacientes* necesita *ver pacientes*), se activa sola.
- El administrador siempre tiene acceso total, no puede desactivarse a sí mismo y siempre debe quedar al menos uno activo.
- Usuarios y Profesionales son exclusivos del administrador.

Accesos disponibles: ver / registrar-editar / eliminar pacientes; ver turnos; dar y cancelar turnos; ver horario de profesionales; Admisión; Preconsulta; Consulta; ver historia clínica; ver reportes.
La lista y los accesos estándar de cada rol están en `config/accesos.php` (para agregar un acceso nuevo se declara ahí y se protege la ruta con `$acceso('clave')`).

### Accesos estándar por rol

| Rol | Pacientes | Turnos | Horario | Admisión | Preconsulta | Consulta | Historia clínica | Reportes |
|---|---|---|---|---|---|---|---|---|
| Recepción / Admisión | ver y editar | ver y dar | sí | sí | – | – | – | – |
| Enfermería | ver | – | sí | – | sí | – | sí | – |
| Médico | ver | ver (solo los suyos) | sí | – | – | sí | sí | sí |
| Otro personal | ver | – | sí | – | – | – | – | – |
| Administrador | todo | todo | sí | sí | sí | sí | sí | sí |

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
app/Http/Middleware/PermisoMiddleware  control de accesos por usuario
app/Http/Middleware/RoleMiddleware     zonas solo para el administrador
app/Http/Controllers/UsuarioController usuarios e interruptores de accesos
config/accesos.php                  lista de accesos y accesos estándar por rol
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

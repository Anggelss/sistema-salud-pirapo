# Cambios realizados en módulos HIS

Se actualizaron los módulos de Admisión, Preconsulta, Consulta y Reportes sobre el proyecto Laravel existente.

## Archivos modificados
- `app/Http/Controllers/AdmisionController.php`
- `app/Http/Controllers/PreconsultaController.php`
- `app/Http/Controllers/ConsultaController.php`
- `app/Http/Controllers/ReporteController.php`
- `app/Models/Atencion.php`
- `app/Models/Preconsulta.php`
- `app/Models/Consulta.php`
- `app/Models/Paciente.php`
- `resources/views/admision/index.blade.php`
- `resources/views/preconsulta/index.blade.php`
- `resources/views/preconsulta/edit.blade.php`
- `resources/views/consulta/edit.blade.php`
- `resources/views/consulta/show.blade.php`
- `resources/views/reportes/index.blade.php`

## Migración nueva
`database/migrations/2026_11_15_000001_add_his_fields_to_consultas_table.php`

La migración agrega a `consultas` los campos usados por el formulario: anamnesis, código y nombre del diagnóstico, tipo de diagnóstico y observación.

## Cómo aplicar en Docker / Laravel Sail
1. Descomprimir el proyecto y copiar/sobrescribir sus carpetas sobre una copia de seguridad del proyecto actual.
2. Mantener el archivo `.env` que ya utiliza tu instalación y no reemplazarlo.
3. Desde PowerShell, ubicarse en la carpeta del proyecto y ejecutar:

```powershell
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan optimize:clear
```

4. Recargar el sistema y probar el flujo: Admisión → Preconsulta → Consulta → Reportes.

Si ejecutas Laravel sin Sail, usar `php artisan migrate` y `php artisan optimize:clear`.

## Alcance y pendientes
Estos cambios mejoran el flujo básico y los campos principales. No convierten el prototipo en el HIS oficial ni implementan integraciones externas, sincronización, exportación Excel/PDF, catálogo completo CIE-10/CIE-9, formularios epidemiológicos especiales ni todos los filtros/reportes del manual. Los datos de catálogos deben cargarse y validarse antes de uso real. No usar con datos clínicos reales sin revisión técnica, pruebas y autorización institucional.

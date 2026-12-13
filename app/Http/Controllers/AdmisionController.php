<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Profesional;
use App\Models\Turno;
use App\Rules\DistritoValido;
use App\Rules\NumeroDocumento;
use App\Rules\SoloLetras;
use App\Rules\Telefono;
use App\Rules\TextoLimpio;
use App\Support\Texto;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * ADMISIÓN (según el Manual de Usuario HIS Ambulatoria)
 *
 *  1. Buscar      : por Cédula (1), Pasaporte/Extranjero (2) o No tiene documento (3)
 *  2. Editar      : formulario "Admisión: Editar". Cambia según el caso:
 *                     cedula      -> paciente con cédula paraguaya
 *                     extranjero  -> pasaporte u otro documento extranjero
 *                     conocido    -> sin documento, se conocen los datos (código provisorio)
 *                     desconocido -> sin documento y sin datos (solo el sexo es obligatorio)
 *  3. Asignar     : "Ver horarios": elegir el profesional según el tipo de atención
 *  4. Confirmar   : crea la atención; el paciente pasa a Preconsulta y Consulta del profesional
 */
class AdmisionController extends Controller
{
    private const COLUMNAS_PACIENTE = [
        'tipo_documento', 'numero_documento', 'primer_nombre', 'segundo_nombre', 'primer_apellido',
        'segundo_apellido', 'apellido_casada', 'fecha_nacimiento', 'sexo', 'pais_nacimiento',
        'departamento_nacimiento', 'distrito_nacimiento', 'nacionalidad', 'estado_conyugal',
        'departamento', 'distrito', 'barrio', 'area', 'direccion', 'numero_casa', 'referencia', 'sector',
        'manzana', 'residencia_ocasional', 'telefono', 'telefono_alternativo', 'email', 'pueblo_indigena',
        'nivel_educativo', 'seguro_medico', 'situacion_laboral', 'ocupacion', 'profesion',
    ];

    // ---------------------------------------------------------------- 1) BUSCAR
    public function index()
    {
        return $this->pantallaBusqueda(null);
    }

    private function pantallaBusqueda(?array $resultado)
    {
        return view('admision.index', [
            'resultado' => $resultado,
            'turnosHoy' => Turno::with(['paciente', 'medico'])
                ->whereDate('fecha', today())->where('estado', 'pendiente')->orderBy('hora')->get(),
            'admitidosHoy' => Atencion::with('paciente')->whereDate('created_at', today())->latest()->get(),
        ]);
    }

    public function buscar(Request $request)
    {
        $tipo = $request->input('tipo_documento');
        $desconocido = $request->boolean('desconocido');
        $sinDocConocido = fn () => $tipo === '3' && !$desconocido;

        // La búsqueda también se hace en MAYÚSCULAS (es una consulta GET, no pasa por el filtro de datos)
        $request->merge(collect($request->only(['numero_documento', 'primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido']))
            ->map(fn ($v) => Texto::mayus($v))->all());

        $request->validate([
            'tipo_documento' => ['required', Rule::in(['1', '2', '3'])],
            'numero_documento' => [Rule::requiredIf(fn () => in_array($tipo, ['1', '2'], true)), 'nullable', 'string', 'max:40', new NumeroDocumento($tipo)],
            'primer_nombre' => [Rule::requiredIf($sinDocConocido), 'nullable', 'string', 'max:60', new SoloLetras],
            'segundo_nombre' => ['nullable', 'string', 'max:60', new SoloLetras],
            'primer_apellido' => [Rule::requiredIf($sinDocConocido), 'nullable', 'string', 'max:60', new SoloLetras],
            'segundo_apellido' => ['nullable', 'string', 'max:60', new SoloLetras],
            'fecha_nacimiento' => [Rule::requiredIf($sinDocConocido), 'nullable', 'date', 'before_or_equal:today'],
            'anio_nacimiento' => [Rule::requiredIf(fn () => $tipo === '3' && $desconocido), 'nullable', 'integer', 'between:1900,' . now()->year],
        ]);

        // Con cédula o pasaporte: si ya existe se abre para editar; si no, se abre vacío
        if ($tipo !== '3') {
            $numero = trim($request->numero_documento);
            $paciente = Paciente::where('tipo_documento', $tipo)->where('numero_documento', $numero)->first();

            return $paciente
                ? redirect()->route('admision.editar', $paciente)
                : redirect()->route('admision.nuevo', ['tipo_documento' => $tipo, 'numero_documento' => $numero]);
        }

        // Sin documento: el sistema genera el código provisorio y muestra si ya existe
        $codigo = $desconocido
            ? Paciente::codigoDesconocido((int) $request->anio_nacimiento)
            : Paciente::codigoProvisorio($request->only(['primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido']), Carbon::parse($request->fecha_nacimiento));

        return $this->pantallaBusqueda([
            'codigo' => $codigo,
            'paciente' => Paciente::where('tipo_documento', '3')->where('numero_documento', $codigo)->first(),
            'datos' => $request->only(['primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'fecha_nacimiento', 'anio_nacimiento'])
                + ['tipo_documento' => '3', 'numero_documento' => $codigo, 'desconocido' => $desconocido ? 1 : 0],
        ]);
    }

    // ---------------------------------------------------------------- 2) EDITAR
    /** Paciente nuevo: se abre el formulario con lo que ya se sabe (documento o código). */
    public function nuevo(Request $request)
    {
        $tipo = $request->input('tipo_documento');
        abort_unless(in_array($tipo, ['1', '2', '3'], true) && $request->filled('numero_documento'), 404);

        $desconocido = $tipo === '3' && $request->boolean('desconocido');
        $paciente = new Paciente([
            'tipo_documento' => $tipo,
            'numero_documento' => $request->numero_documento,
            'paciente_desconocido' => $desconocido,
        ]);

        if ($tipo === '3' && !$desconocido) {
            $paciente->fill($request->only(['primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'fecha_nacimiento']));
        }
        if ($desconocido) {
            $paciente->fill(['primer_nombre' => 'PACIENTE', 'primer_apellido' => 'DESCONOCIDO', 'fecha_nacimiento' => (int) $request->anio_nacimiento . '-01-01']);
        }

        return $this->formulario($paciente, null);
    }

    /** Paciente que ya existe: se abre con sus datos completados. */
    public function editar(Request $request, Paciente $paciente)
    {
        if ($bloqueo = $this->bloqueoPorBaja($paciente)) {
            return $bloqueo;
        }

        return $this->formulario($paciente, $request->input('turno_id'));
    }

    private function formulario(Paciente $paciente, $turnoId)
    {
        $turno = null;
        if ($turnoId && $paciente->exists) {
            $turno = Turno::where('id', $turnoId)->where('paciente_id', $paciente->id)
                ->where('estado', 'pendiente')->whereDate('fecha', today())->first();
        }

        return view('admision.editar', [
            'paciente' => $paciente,
            'modo' => $this->modo($paciente->tipo_documento, (bool) $paciente->paciente_desconocido),
            'turno' => $turno,
        ]);
    }

    private function modo(string $tipo, bool $desconocido): string
    {
        if ($tipo === '1') {
            return 'cedula';
        }
        if ($tipo === '2') {
            return 'extranjero';
        }
        return $desconocido ? 'desconocido' : 'conocido';
    }

    public function guardar(Request $request)
    {
        $paciente = $request->filled('paciente_id') ? Paciente::findOrFail($request->paciente_id) : null;
        if ($paciente && ($bloqueo = $this->bloqueoPorBaja($paciente))) {
            return $bloqueo;
        }
        $tipo = $request->input('tipo_documento');
        abort_unless(in_array($tipo, ['1', '2', '3'], true), 404);

        // Ortografía de ubicaciones: "pirapo" se corrige a "PIRAPÓ"; "pirapopo" se rechaza con sugerencia
        $this->corregirUbicaciones($request);

        $desconocido = $tipo === '3' && $request->boolean('paciente_desconocido');
        $modo = $this->modo($tipo, $desconocido);

        // Menores de 18 años: el estado conyugal es "Menor" (se completa solo)
        if ($modo !== 'desconocido' && $request->filled('fecha_nacimiento') && !$request->filled('estado_conyugal')) {
            try {
                if (Carbon::parse($request->fecha_nacimiento)->age < 18) {
                    $request->merge(['estado_conyugal' => 'Menor']);
                }
            } catch (\Throwable $e) {
                // fecha inválida: la validación de abajo lo informa
            }
        }

        $reglas = [
            'tipo_documento' => ['required', Rule::in(['1', '2', '3'])],
            'numero_documento' => ['required', 'string', 'max:60', new NumeroDocumento($tipo),
                Rule::unique('pacientes', 'numero_documento')->where('tipo_documento', $tipo)->ignore($paciente?->id)],
            'tipo_atencion' => ['required', Rule::in(Atencion::TIPOS)],
            'turno_id' => ['nullable', 'exists:turnos,id'],
            'sexo' => ['required', Rule::in(['M', 'F', 'I'])],
        ];

        if ($modo === 'desconocido') {
            // Solo el sexo es obligatorio; lo demás lo completa el sistema
            $reglas['anio_nacimiento'] = [Rule::requiredIf(fn () => !$paciente), 'nullable', 'integer', 'between:1900,' . now()->year];
        } else {
            $nacidoEnParaguay = $request->input('pais_nacimiento') === 'PARAGUAY';
            $texto = ['nullable', 'string', 'max:120', new TextoLimpio];
            $reglas += [
                'primer_nombre' => ['required', 'string', 'max:60', new SoloLetras],
                'segundo_nombre' => ['nullable', 'string', 'max:60', new SoloLetras],
                'primer_apellido' => ['required', 'string', 'max:60', new SoloLetras],
                'segundo_apellido' => ['nullable', 'string', 'max:60', new SoloLetras],
                'apellido_casada' => ['nullable', 'string', 'max:60', new SoloLetras],
                'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
                'pais_nacimiento' => ['required', Rule::in(array_keys(config('his.paises')))],
                // Nacido en Paraguay: el departamento y el distrito de nacimiento tienen que existir
                'departamento_nacimiento' => $nacidoEnParaguay ? ['required', Rule::in(config('his.departamentos'))] : ['nullable', 'string', 'max:60'],
                'distrito_nacimiento' => $nacidoEnParaguay
                    ? ['required', 'string', 'max:80', new DistritoValido($request->input('departamento_nacimiento'))]
                    : ['nullable', 'string', 'max:80'],
                'nacionalidad' => ['required', Rule::in(array_values(config('his.paises')))],
                'estado_conyugal' => ['required', Rule::in(config('his.estado_conyugal'))],
                'departamento' => ['required', Rule::in(array_merge(config('his.departamentos'), ['EXTRANJERO']))],
                'distrito' => ['required', 'string', 'max:80', new DistritoValido($request->input('departamento'))],
                'barrio' => ['required', 'string', 'max:100', new TextoLimpio],
                'telefono' => ['required', new Telefono],
                'proteccion_privacidad' => ['nullable', 'boolean'],
                'area' => ['nullable', Rule::in(['Urbana', 'Rural'])],
                'direccion' => $texto, 'numero_casa' => ['nullable', 'string', 'max:20', new TextoLimpio], 'referencia' => $texto,
                'sector' => ['nullable', 'string', 'max:60', new TextoLimpio], 'manzana' => ['nullable', 'string', 'max:60', new TextoLimpio],
                'residencia_ocasional' => $texto,
                'telefono_alternativo' => ['nullable', new Telefono],
                'email' => ['nullable', 'email', 'max:120'],
                'pueblo_indigena' => ['nullable', Rule::in(config('his.pueblos_indigenas'))],
                'nivel_educativo' => ['nullable', 'string', 'max:60'], 'seguro_medico' => ['nullable', 'string', 'max:100'],
                'situacion_laboral' => ['nullable', 'string', 'max:60'],
                'ocupacion' => ['nullable', 'string', 'max:100', new TextoLimpio], 'profesion' => ['nullable', 'string', 'max:100', new TextoLimpio],
                // ¿Viene referido?: si es Sí, hay que indicar de dónde (el distrito debe existir en esa región)
                'viene_referido' => ['nullable', 'boolean'],
                'referido_region' => [Rule::requiredIf(fn () => $request->boolean('viene_referido')), 'nullable', Rule::in(config('his.departamentos'))],
                'referido_distrito' => [Rule::requiredIf(fn () => $request->boolean('viene_referido')), 'nullable', 'string', 'max:80', new DistritoValido($request->input('referido_region'))],
                'referido_establecimiento' => [Rule::requiredIf(fn () => $request->boolean('viene_referido')), 'nullable', 'string', 'max:120', new TextoLimpio],
                // Acompañante (menores de edad)
                'tipo_acompanante' => ['nullable', Rule::in(config('his.tipos_acompanante'))],
                'cedula_acompanante' => ['nullable', 'regex:/^[A-Z0-9]{4,20}$/'],
                'nombre_acompanante' => ['nullable', 'string', 'max:120', new SoloLetras],
            ];
        }

        $datos = $request->validate($reglas);

        // ----- Datos del paciente que se guardan -----
        if ($modo === 'desconocido') {
            $anio = (int) ($datos['anio_nacimiento'] ?? 0);
            $datosPaciente = [
                'tipo_documento' => '3', 'numero_documento' => $datos['numero_documento'], 'paciente_desconocido' => true,
                'primer_nombre' => 'PACIENTE', 'segundo_nombre' => null, 'primer_apellido' => 'DESCONOCIDO',
                'segundo_apellido' => null, 'apellido_casada' => null,
                'fecha_nacimiento' => $paciente ? $paciente->fecha_nacimiento->toDateString() : Carbon::create($anio, 1, 1)->toDateString(),
                'sexo' => $datos['sexo'],
                'pais_nacimiento' => 'No aplica', 'departamento_nacimiento' => 'No aplica', 'distrito_nacimiento' => 'No aplica',
                'nacionalidad' => 'No aplica', 'estado_conyugal' => 'No aplica',
                'departamento' => 'No aplica', 'distrito' => 'No aplica', 'barrio' => 'No aplica', 'telefono' => '0000',
                'proteccion_privacidad' => false, 'codigo_privacidad' => null,
            ];
        } else {
            $datosPaciente = collect($datos)->only(self::COLUMNAS_PACIENTE)->all();
            $datosPaciente['paciente_desconocido'] = false;

            // Apellido de casada: solo si es mujer y su estado conyugal lo permite; en otro caso se borra
            if ($datos['sexo'] !== 'F' || !in_array($datos['estado_conyugal'], config('his.estados_con_apellido_casada'), true)) {
                $datosPaciente['apellido_casada'] = null;
            }

            // Nacido en el extranjero: Departamento y Distrito de nacimiento = "No aplica", sin pueblo indígena
            if ($datos['pais_nacimiento'] !== 'PARAGUAY') {
                $datosPaciente['departamento_nacimiento'] = 'No aplica';
                $datosPaciente['distrito_nacimiento'] = 'No aplica';
                $datosPaciente['pueblo_indigena'] = null;
            }
            // Reside en el extranjero: Departamento "EXTRANJERO", el distrito es el país y el barrio no aplica
            if ($datos['departamento'] === 'EXTRANJERO') {
                $datosPaciente['barrio'] = 'No aplica';
            }
            // Protección de privacidad: código con iniciales + día y mes de nacimiento
            $privacidad = $request->boolean('proteccion_privacidad');
            $datosPaciente['proteccion_privacidad'] = $privacidad;
            $datosPaciente['codigo_privacidad'] = $privacidad ? Paciente::codigoPrivacidad($datos, Carbon::parse($datos['fecha_nacimiento'])) : null;
        }

        $paciente = $paciente ? tap($paciente)->update($datosPaciente) : Paciente::create($datosPaciente);

        // Lo propio de esta visita queda guardado hasta confirmar al profesional
        $turnoId = null;
        if (!empty($datos['turno_id'])) {
            $turnoId = Turno::where('id', $datos['turno_id'])->where('paciente_id', $paciente->id)
                ->where('estado', 'pendiente')->whereDate('fecha', today())->value('id');
        }
        session(["admision.{$paciente->id}" => [
            'tipo_atencion' => $datos['tipo_atencion'],
            'turno_id' => $turnoId,
            'viene_referido' => $request->boolean('viene_referido'),
            'referido_region' => $datos['referido_region'] ?? null,
            'referido_distrito' => $datos['referido_distrito'] ?? null,
            'referido_establecimiento' => $datos['referido_establecimiento'] ?? null,
            'tipo_acompanante' => $datos['tipo_acompanante'] ?? null,
            'cedula_acompanante' => $datos['cedula_acompanante'] ?? null,
            'nombre_acompanante' => $datos['nombre_acompanante'] ?? null,
        ]]);

        return redirect()->route('admision.asignar', $paciente)->with('success', 'Éxito. OK, PACIENTE DATOS GUARDADOS');
    }

    // ---------------------------------------------------------------- 3) ASIGNAR PROFESIONAL
    public function asignar(Paciente $paciente)
    {
        if ($bloqueo = $this->bloqueoPorBaja($paciente)) {
            return $bloqueo;
        }

        $visita = session("admision.{$paciente->id}");
        if (!$visita) {
            return redirect()->route('admision.editar', $paciente)->with('error', 'Primero guarde los datos del paciente.');
        }

        $turno = !empty($visita['turno_id']) ? Turno::find($visita['turno_id']) : null;

        return view('admision.asignar', [
            'paciente' => $paciente,
            'visita' => $visita,
            'turno' => $turno,
            'preseleccion' => old('medico_id', $turno?->medico_id),
            // Urgencia muestra la grilla de Guardia; los demás tipos, Mañana / Tarde / Noche
            'profesionales' => Profesional::disponiblesParaAtencion($visita['tipo_atencion'])->groupBy('turno'),
            'admitidos' => Atencion::whereDate('created_at', today())->whereNotNull('medico_id')
                ->selectRaw('medico_id, COUNT(*) as total')->groupBy('medico_id')->pluck('total', 'medico_id'),
        ]);
    }

    // ---------------------------------------------------------------- 4) CONFIRMAR
    public function confirmar(Request $request, Paciente $paciente)
    {
        if ($bloqueo = $this->bloqueoPorBaja($paciente)) {
            return $bloqueo;
        }

        $visita = session("admision.{$paciente->id}");
        if (!$visita) {
            return redirect()->route('admision.editar', $paciente)->with('error', 'Primero guarde los datos del paciente.');
        }

        $datos = $request->validate(
            ['medico_id' => ['required', 'exists:users,id']],
            ['medico_id.required' => 'Seleccione el profesional que atenderá al paciente.']
        );

        $profesional = Profesional::disponiblesParaAtencion($visita['tipo_atencion'])->firstWhere('user_id', (int) $datos['medico_id']);
        if (!$profesional) {
            return back()->with('error', 'Ese profesional no atiende hoy este tipo de atención.');
        }
        // Un profesional de permiso no puede admitir pacientes
        if ($permiso = $profesional->permisoActual()) {
            return back()->with('error', $profesional->user->name . ': ' . $permiso->mensaje);
        }
        // No admitir dos veces al mismo paciente si todavía no terminó su atención
        if (Atencion::where('paciente_id', $paciente->id)->whereIn('estado', ['A', 'P', 'R'])->exists()) {
            session()->forget("admision.{$paciente->id}");
            return redirect()->route('admision.index')->with('error', 'Ese paciente ya está admitido y todavía no terminó su atención.');
        }

        $turno = !empty($visita['turno_id']) ? Turno::find($visita['turno_id']) : null;

        DB::transaction(function () use ($paciente, $visita, $profesional, $turno) {
            Atencion::create([
                'paciente_id' => $paciente->id,
                'turno_id' => $turno?->id,
                'medico_id' => $profesional->user_id,
                'servicio' => $profesional->servicio,
                'tipo_atencion' => $visita['tipo_atencion'],
                'motivo' => $turno?->motivo,
                'estado' => 'A',
                'orden' => Atencion::siguienteOrden(),
                'viene_referido' => $visita['viene_referido'],
                'referido_region' => $visita['referido_region'],
                'referido_distrito' => $visita['referido_distrito'],
                'referido_establecimiento' => $visita['referido_establecimiento'],
                'tipo_acompanante' => $visita['tipo_acompanante'],
                'cedula_acompanante' => $visita['cedula_acompanante'],
                'nombre_acompanante' => $visita['nombre_acompanante'],
            ]);
            $turno?->update(['estado' => 'admitido']);
        });

        session()->forget("admision.{$paciente->id}");

        return redirect()->route('admision.index')->with('success', 'Éxito. OK, ADMISIÓN DATOS GUARDADOS');
    }

    // ---------------------------------------------------------------- CANCELAR (el paciente no vino)
    /** Saca al paciente de las listas de Preconsulta y Consulta y deja registrado el motivo. */
    public function cancelar(Request $request, Atencion $atencion)
    {
        $datos = $request->validate(
            ['motivo_cancelacion' => ['required', Rule::in(Atencion::MOTIVOS_CANCELACION)]],
            ['motivo_cancelacion.required' => 'Seleccione por qué se cancela la atención.']
        );

        if (!in_array($atencion->estado, ['A', 'P', 'R'], true)) {
            return back()->with('error', 'Esa atención ya no se puede cancelar: ya fue atendida o ya estaba cancelada.');
        }

        $atencion->update([
            'estado' => 'X',
            'motivo_cancelacion' => $datos['motivo_cancelacion'],
            'cancelado_at' => now(),
            'cancelado_por' => auth()->id(),
        ]);

        return redirect()->route('admision.index')
            ->with('success', 'Atención cancelada: ' . $atencion->paciente->nombre_completo . ' (' . $datos['motivo_cancelacion'] . ').');
    }

    // ---------------------------------------------------------------- AYUDAS
    /** Un paciente dado de baja no se puede admitir (primero hay que reactivarlo desde su ficha). */
    private function bloqueoPorBaja(Paciente $paciente)
    {
        if (!$paciente->de_baja) {
            return null;
        }

        return redirect()->route('admision.index')->with('error',
            'El paciente ' . $paciente->nombre_completo . ' fue dado de baja el ' . $paciente->fecha_baja?->format('d/m/Y')
            . ' (' . $paciente->motivo_baja . '). No se puede admitir: un usuario autorizado debe reactivarlo desde su ficha.');
    }

    /** Deja las ubicaciones escritas como figuran en el catálogo oficial (con sus tildes). */
    private function corregirUbicaciones(Request $request): void
    {
        $cambios = [];

        $dep = Texto::enCatalogo($request->input('departamento'), array_merge(config('his.departamentos'), ['EXTRANJERO']));
        if ($dep) {
            $cambios['departamento'] = $dep;
            $lista = $dep === 'EXTRANJERO' ? array_keys(config('his.paises')) : (config('his.distritos')[$dep] ?? []);
            if ($d = Texto::enCatalogo($request->input('distrito'), $lista)) {
                $cambios['distrito'] = $d;
            }
        }

        $depNac = Texto::enCatalogo($request->input('departamento_nacimiento'), config('his.departamentos'));
        if ($depNac) {
            $cambios['departamento_nacimiento'] = $depNac;
            if ($d = Texto::enCatalogo($request->input('distrito_nacimiento'), config('his.distritos')[$depNac] ?? [])) {
                $cambios['distrito_nacimiento'] = $d;
            }
        }

        $region = Texto::enCatalogo($request->input('referido_region'), config('his.departamentos'));
        if ($region) {
            $cambios['referido_region'] = $region;
            if ($d = Texto::enCatalogo($request->input('referido_distrito'), config('his.distritos')[$region] ?? [])) {
                $cambios['referido_distrito'] = $d;
            }
        }

        $request->merge($cambios);
    }
}

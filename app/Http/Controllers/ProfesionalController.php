<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Rules\SoloLetras;
use App\Models\Consulta;
use App\Models\PermisoProfesional;
use App\Models\Profesional;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/** Solo el administrador: alta de profesionales, su horario y sus permisos. */
class ProfesionalController extends Controller
{
    private function reglas(?Profesional $profesional = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120', new SoloLetras],
            'numero_registro' => ['required', 'string', 'max:30', Rule::unique('profesionales', 'numero_registro')->ignore($profesional?->id)],
            'servicio' => ['required', Rule::in(Profesional::SERVICIOS)],
            'consultorio' => ['nullable', 'string', 'max:20'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'dias' => ['required', 'array'],
            'dias.*' => ['integer', 'between:1,7'],
            'tipos_atencion' => ['nullable', 'array'],
            'tipos_atencion.*' => [Rule::in(Atencion::TIPOS)],
            'guardia' => ['nullable', 'boolean'],
        ];
    }

    public function index()
    {
        $profesionales = Profesional::with(['user', 'permisos' => fn ($q) => $q->where('hasta', '>=', now())])
            ->get()->sortBy(fn ($p) => $p->user->name);

        return view('profesionales.index', compact('profesionales'));
    }

    public function create()
    {
        return view('profesionales.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas() + [
            'cedula' => ['required', 'string', 'max:20', 'unique:users,cedula'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($datos, $request) {
            $user = User::create([
                'name' => $datos['name'], 'cedula' => $datos['cedula'],
                'password' => Hash::make($datos['password']), 'rol' => 'medico',
            ]);
            $user->profesional()->create([
                'numero_registro' => $datos['numero_registro'], 'servicio' => $datos['servicio'],
                'consultorio' => $datos['consultorio'] ?? null, 'hora_inicio' => $datos['hora_inicio'],
                'hora_fin' => $datos['hora_fin'], 'dias' => array_map('intval', $datos['dias']),
                'tipos_atencion' => array_values($datos['tipos_atencion'] ?? ['Externa']), 'guardia' => $request->boolean('guardia'),
            ]);
        });

        return redirect()->route('profesionales.index')->with('success', 'Profesional registrado. Ya puede iniciar sesión con su cédula.');
    }

    public function edit(Profesional $profesional)
    {
        $profesional->load(['user', 'permisos' => fn ($q) => $q->latest('desde')]);

        return view('profesionales.edit', compact('profesional'));
    }

    public function update(Request $request, Profesional $profesional)
    {
        $datos = $request->validate($this->reglas($profesional) + [
            'cedula' => ['required', 'string', 'max:20', Rule::unique('users', 'cedula')->ignore($profesional->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($datos, $profesional, $request) {
            $profesional->user->name = $datos['name'];
            $profesional->user->cedula = $datos['cedula'];
            if (!empty($datos['password'])) {
                $profesional->user->password = Hash::make($datos['password']);
            }
            $profesional->user->save();

            $profesional->update([
                'numero_registro' => $datos['numero_registro'], 'servicio' => $datos['servicio'],
                'consultorio' => $datos['consultorio'] ?? null, 'hora_inicio' => $datos['hora_inicio'],
                'hora_fin' => $datos['hora_fin'], 'dias' => array_map('intval', $datos['dias']),
                'tipos_atencion' => array_values($datos['tipos_atencion'] ?? ['Externa']), 'guardia' => $request->boolean('guardia'),
            ]);
        });

        return redirect()->route('profesionales.index')->with('success', 'Profesional actualizado.');
    }

    public function destroy(Profesional $profesional)
    {
        if (Consulta::where('medico_id', $profesional->user_id)->exists()) {
            return back()->with('error', 'No se puede eliminar: ya tiene consultas registradas.');
        }

        $profesional->user->delete(); // borra también su ficha de profesional y sus permisos
        return redirect()->route('profesionales.index')->with('success', 'Profesional eliminado.');
    }

    // ----- Permisos (el profesional no admite pacientes mientras dure) -----
    public function agregarPermiso(Request $request, Profesional $profesional)
    {
        $datos = $request->validate([
            'desde' => ['required', 'date'],
            'hasta' => ['required', 'date', 'after:desde'],
            'motivo' => ['nullable', 'string', 'max:255'],
        ]);

        $profesional->permisos()->create($datos);

        return back()->with('success', 'Permiso registrado.');
    }

    public function quitarPermiso(PermisoProfesional $permiso)
    {
        $permiso->delete();

        return back()->with('success', 'Permiso eliminado.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\SoloLetras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/** Solo el administrador: crear usuarios y decidir qué puede hacer cada uno. */
class UsuarioController extends Controller
{
    public function index()
    {
        return view('usuarios.index', [
            'usuarios' => User::orderBy('name')->get(),
            'total' => count(config('accesos.permisos')),
        ]);
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:120', new SoloLetras],
            'cedula' => ['required', 'string', 'max:20', 'unique:users,cedula'],
            'password' => ['required', 'string', 'min:6'],
            'rol' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        $usuario = User::create([
            'name' => $datos['name'], 'cedula' => $datos['cedula'],
            'password' => Hash::make($datos['password']), 'rol' => $datos['rol'],
        ]);

        return redirect()->route('usuarios.edit', $usuario)
            ->with('success', 'Usuario creado. Ahora puede ajustar sus accesos con los interruptores.');
    }

    public function edit(User $usuario)
    {
        // Permisos agrupados por tema para mostrarlos en tarjetas
        $grupos = collect(config('accesos.permisos'))
            ->map(fn ($permiso, $clave) => $permiso + ['clave' => $clave])
            ->groupBy('grupo');

        return view('usuarios.edit', [
            'usuario' => $usuario,
            'grupos' => $grupos,
            'efectivos' => $usuario->accesosEfectivos(),
            'porRol' => ['admin' => array_keys(config('accesos.permisos'))] + config('accesos.por_rol'),
            'dependencias' => config('accesos.dependencias'),
            'esYo' => $usuario->id === auth()->id(),
        ]);
    }

    public function update(Request $request, User $usuario)
    {
        $esYo = $usuario->id === auth()->id();
        $claves = array_keys(config('accesos.permisos'));

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:120', new SoloLetras],
            'cedula' => ['required', 'string', 'max:20', Rule::unique('users', 'cedula')->ignore($usuario->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'rol' => [$esYo ? 'nullable' : 'required', Rule::in(array_keys(User::ROLES))],
            'accesos' => ['nullable', 'array'],
            'accesos.*' => [Rule::in($claves)],
        ]);

        // Uno mismo no puede cambiarse el rol ni desactivarse (para no quedar sin acceso)
        $nuevoRol = $esYo ? $usuario->rol : $datos['rol'];
        $nuevoActivo = $esYo ? true : $request->boolean('activo');

        // Siempre debe quedar al menos un administrador activo
        $dejaDeSerAdmin = $usuario->rol === 'admin' && $usuario->activo && ($nuevoRol !== 'admin' || !$nuevoActivo);
        if ($dejaDeSerAdmin && User::where('rol', 'admin')->where('activo', true)->count() <= 1) {
            return back()->withInput()->with('error', 'Debe quedar al menos un administrador activo.');
        }

        $usuario->name = $datos['name'];
        $usuario->cedula = $datos['cedula'];
        $usuario->rol = $nuevoRol;
        $usuario->activo = $nuevoActivo;
        if (!empty($datos['password'])) {
            $usuario->password = Hash::make($datos['password']);
        }

        // Interruptor "personalizar" apagado (o administrador) = usa los accesos estándar del rol
        if ($nuevoRol === 'admin' || !$request->boolean('personalizar')) {
            $usuario->accesos = null;
        } else {
            $usuario->accesos = $this->conDependencias($request->input('accesos', []));
        }
        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario "' . $usuario->name . '" actualizado.');
    }

    /** Si se activó algo que necesita otra cosa (ej. editar pacientes necesita verlos), se agrega sola. */
    private function conDependencias(array $accesos): array
    {
        foreach (config('accesos.dependencias') as $clave => $requeridos) {
            if (in_array($clave, $accesos, true)) {
                $accesos = array_merge($accesos, $requeridos);
            }
        }
        return array_values(array_unique($accesos));
    }
}

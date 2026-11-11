<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Reglas del formulario de paciente (sirve para crear y para editar). */
class PacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // los permisos ya se controlan en las rutas
    }

    public function rules(): array
    {
        $paciente = $this->route('paciente'); // vacío al crear, el paciente al editar

        return [
            'tipo_documento' => ['required', Rule::in(['1', '2', '3'])],
            'numero_documento' => ['required', 'string', 'max:20', Rule::unique('pacientes', 'numero_documento')->ignore($paciente?->id)],
            'primer_nombre' => ['required', 'string', 'max:60'],
            'segundo_nombre' => ['nullable', 'string', 'max:60'],
            'primer_apellido' => ['required', 'string', 'max:60'],
            'segundo_apellido' => ['nullable', 'string', 'max:60'],
            'apellido_casada' => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'sexo' => ['required', Rule::in(['M', 'F', 'I'])],
            'nacionalidad' => ['required', 'string', 'max:60'],
            'departamento' => ['required', 'string', 'max:60'],
            'distrito' => ['required', 'string', 'max:60'],
            'barrio' => ['nullable', 'string', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'seguro_medico' => ['nullable', 'string', 'max:100'],
        ];
    }
}

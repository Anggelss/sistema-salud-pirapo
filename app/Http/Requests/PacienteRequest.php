<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\DistritoValido;
use App\Rules\NumeroDocumento;
use App\Rules\SoloLetras;
use App\Rules\Telefono;
use App\Rules\TextoLimpio;
use App\Support\Texto;
use Illuminate\Validation\Rule;

/** Reglas del formulario de paciente (sirve para crear y para editar). */
class PacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // los permisos ya se controlan en las rutas
    }

    /** Antes de validar: "pirapo" se corrige a "PIRAPÓ" si existe en el catálogo oficial. */
    protected function prepareForValidation(): void
    {
        $cambios = [];
        $departamento = Texto::enCatalogo($this->input('departamento'), array_merge(config('his.departamentos'), ['EXTRANJERO']));
        if ($departamento) {
            $cambios['departamento'] = $departamento;
            $distritos = $departamento === 'EXTRANJERO' ? array_keys(config('his.paises')) : (config('his.distritos')[$departamento] ?? []);
            if ($distrito = Texto::enCatalogo($this->input('distrito'), $distritos)) {
                $cambios['distrito'] = $distrito;
            }
        }
        // Apellido de casada: solo existe para mujeres
        if ($this->input('sexo') !== 'F') {
            $cambios['apellido_casada'] = null;
        }

        $this->merge($cambios);
    }

    public function rules(): array
    {
        $paciente = $this->route('paciente'); // vacío al crear, el paciente al editar
        $tipo = $this->input('tipo_documento');
        $texto = ['nullable', 'string', 'max:255', new TextoLimpio];

        return [
            'tipo_documento' => ['required', Rule::in(['1', '2', '3'])],
            'numero_documento' => ['required', 'string', 'max:20', new NumeroDocumento($tipo),
                Rule::unique('pacientes', 'numero_documento')->where('tipo_documento', $tipo)->ignore($paciente?->id)],
            'primer_nombre' => ['required', 'string', 'max:60', new SoloLetras],
            'segundo_nombre' => ['nullable', 'string', 'max:60', new SoloLetras],
            'primer_apellido' => ['required', 'string', 'max:60', new SoloLetras],
            'segundo_apellido' => ['nullable', 'string', 'max:60', new SoloLetras],
            'apellido_casada' => ['nullable', 'string', 'max:60', new SoloLetras],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'sexo' => ['required', Rule::in(['M', 'F', 'I'])],
            'nacionalidad' => ['required', Rule::in(array_values(config('his.paises')))],
            'departamento' => ['required', Rule::in(array_merge(config('his.departamentos'), ['EXTRANJERO']))],
            'distrito' => ['required', 'string', 'max:80', new DistritoValido($this->input('departamento'))],
            'barrio' => ['nullable', 'string', 'max:100', new TextoLimpio],
            'direccion' => $texto,
            'telefono' => ['nullable', new Telefono],
            'seguro_medico' => ['nullable', 'string', 'max:100'],
        ];
    }
}

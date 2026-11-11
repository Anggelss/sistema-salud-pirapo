<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Profesional;
use Illuminate\Http\Request;

class AtencionController extends Controller
{
    /**
     * Re-asignar profesional (desde Preconsulta o Consulta) mientras la consulta no esté completada.
     */
    public function reasignar(Request $request, Atencion $atencion)
    {
        if ($atencion->estado === 'C') {
            return back()->with('error', 'La consulta ya fue completada, no se puede reasignar el profesional.');
        }

        $request->validate(
            ['profesional_id' => 'required|integer|exists:profesionales,id'],
            ['profesional_id.required' => 'Seleccione un profesional de la grilla.', 'profesional_id.exists' => 'El profesional seleccionado no existe.']
        );

        $profesional = Profesional::disponiblesHoy($atencion->tipo_atencion)
            ->firstWhere('id', (int) $request->profesional_id);

        if (!$profesional) {
            return back()
                ->with('abrir_reasignar', true)
                ->withErrors(['profesional_id' => 'El profesional seleccionado no está disponible hoy para este tipo de atención.']);
        }

        $atencion->update([
            'profesional_id' => $profesional->id,
            'servicio'       => $profesional->servicio,
            'tipo_cambiado'  => false,
        ]);

        return back()->with('success', 'Éxito. Profesional reasignado: ' . $profesional->nombre . '.');
    }
}

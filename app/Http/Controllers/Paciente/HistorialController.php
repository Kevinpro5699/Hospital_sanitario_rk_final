<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Historial;
use App\Models\Paciente;
use Illuminate\Support\Facades\Auth;

class HistorialController extends Controller
{
    /**
     * Mostrar todos los historiales del paciente autenticado
     */
    public function ver_historiales()
    {
        // Verificar que el usuario tiene relación con paciente
        if (!Auth::user()->paciente) {
            abort(403, 'No tienes permiso para acceder a esta página');
        }
        
        $pacienteId = Auth::user()->paciente->id;

        $historiales = Historial::where('id_paciente', $pacienteId)
            ->with('paciente')
            ->orderBy('fecha', 'desc')
            ->paginate(6);

        return view('historial.ver_historiales', compact('historiales'));
    }

    /**
     * Mostrar detalle de un historial específico
     */
    public function ver_historial($id)
    {
        // Verificar que el usuario tiene relación con paciente
        if (!Auth::user()->paciente) {
            abort(403, 'No tienes permiso para acceder a esta página');
        }
        
        $pacienteId = Auth::user()->paciente->id;

        $historial = Historial::where('id', $id)
            ->where('id_paciente', $pacienteId)
            ->with('paciente')
            ->firstOrFail();

        $esMedico = false;
        return view('historial.detalle_historial', compact('historial', 'esMedico'));
    }

    /**
     * Mostrar historiales de un paciente específico (para admin)
     */
    public function ver_historiales_paciente($id)
    {
        $paciente = Paciente::findOrFail($id);

        $historiales = Historial::where('id_paciente', $id)
            ->with('paciente')
            ->orderBy('fecha', 'desc')
            ->get();

        return view('historial.ver_historiales_admin', compact('historiales', 'paciente'));
    }
}

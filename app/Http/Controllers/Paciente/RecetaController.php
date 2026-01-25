<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use App\Models\Paciente;
use Illuminate\Support\Facades\Auth;

class RecetaController extends Controller
{
    /**
     * Mostrar todas las recetas del paciente autenticado
     */
    public function ver_recetas()
    {
        $pacienteId = Auth::user()->paciente->id;

        $recetas = Receta::where('id_paciente', $pacienteId)
            ->with(['medico.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('receta.ver_recetas', compact('recetas'));
    }

    /**
     * Mostrar detalle de una receta específica
     */
    public function ver_receta($id)
    {
        $pacienteId = Auth::user()->paciente->id;

        $receta = Receta::where('id', $id)
            ->where('id_paciente', $pacienteId)
            ->with(['medico.user', 'paciente'])
            ->firstOrFail();

        $esMedico = false;
        return view('receta.detalle_receta', compact('receta', 'esMedico'));
    }

    /**
     * Mostrar recetas de un paciente específico (para admin)
     */
    public function ver_recetas_paciente($id)
    {
        $paciente = Paciente::findOrFail($id);

        $recetas = Receta::where('id_paciente', $id)
            ->with(['medico.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('receta.ver_recetas_admin', compact('recetas', 'paciente'));
    }
}

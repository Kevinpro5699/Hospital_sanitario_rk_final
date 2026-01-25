<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Receta;
use App\Models\Historial;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController 
{
    public function index()
    {
        $rol = Auth::user()->rol;

        if ($rol === 'administrador') {
            return $this->admin();
        }

        if ($rol === 'medico' || $rol === 'médico') {
            return $this->medico();
        }

        return $this->paciente();
    }

    /* ADMIN DASHBOARD */
    private function admin()
    {
        $medicosActivos = Medico::count();
        $medicosEliminados = Medico::onlyTrashed()->count();

        $pacientesActivos = Paciente::count();
        $pacientesEliminados = Paciente::onlyTrashed()->count();

        return view('admin', compact(
            'medicosActivos',
            'medicosEliminados',
            'pacientesActivos',
            'pacientesEliminados'
        ));
    }

    /* MÉDICO DASHBOARD */
    public function medico()
    {
        $medicoId = Auth::user()->medico->id;

        $hoy = Carbon::today();

        $citasHoy = Cita::where('id_medico', $medicoId)
            ->whereDate('fecha', $hoy)
            ->where('estado', 'pendiente')
            ->count();

        $proximasCitas = Cita::where('id_medico', $medicoId)
            ->whereDate('fecha', '>', $hoy)
            ->where('estado', 'pendiente')
            ->count();

        $realizadas = Cita::where('id_medico', $medicoId)
            ->where('estado', 'realizada')
            ->count();

        $canceladas = Cita::where('id_medico', $medicoId)
            ->where('estado', 'cancelada')
            ->count();

        return view('medico', compact(
            'citasHoy',
            'proximasCitas',
            'realizadas',
            'canceladas'
        ));
    }


    /* PACIENTE DASHBOARD */
    private function paciente()
    {
        $pacienteId = Auth::user()->paciente->id;

        $hoy = Carbon::today();

        $citasHoy = Cita::where('id_paciente', $pacienteId)
            ->whereDate('fecha', $hoy)
            ->where('estado', 'pendiente')
            ->count();

        $proximasCitas = Cita::where('id_paciente', $pacienteId)
            ->whereDate('fecha', '>', $hoy)
            ->where('estado', 'pendiente')
            ->count();

        $realizadas = Cita::where('id_paciente', $pacienteId)
            ->where('estado', 'realizada')
            ->count();

        $canceladas = Cita::where('id_paciente', $pacienteId)
            ->where('estado', 'cancelada')
            ->count();

        $misRecetas = Receta::where('id_paciente', $pacienteId)->count();

        $misHistoriales = Historial::where('id_paciente', $pacienteId)->count();

        return view('paciente', compact(
            'citasHoy',
            'proximasCitas',
            'realizadas',
            'canceladas',
            'misRecetas',
            'misHistoriales'
        ));
    }
}

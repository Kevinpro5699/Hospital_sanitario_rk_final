<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Cita;
use App\Models\Historial;
use App\Models\Receta;
use App\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MedicoCitaController 
{

    public function ver_citas(Request $request)
    {
        // Obtener el ID del médico autenticado
        $medicoId = Auth::user()->medico->id;
        $search = $request->input('search', '');

        // Obtener las citas del médico autenticado
        $citas = Cita::with('paciente.user')
            ->where('id_medico', $medicoId)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('paciente.user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%');
                    })
                    ->orWhere('fecha', 'like', '%' . $search . '%')
                    ->orWhere('estado', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->paginate(10)
            ->appends($request->query());


        return view('ver_citas_medico', compact('citas', 'search'));
    }

    public function agenda_Hoy(Request $request)
    {
        // Obtener el ID del médico autenticado
        $medicoId = Auth::user()->medico->id;

        $hoy = Carbon::today(); 
        $search = $request->input('search', '');

        // Obtener las citas del médico autenticado
        $citas = Cita::with('paciente.user')
            ->where('id_medico', $medicoId)
            ->whereDate('fecha', $hoy)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('paciente.user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%')
                            ->orWhere('dni', 'like', '%' . $search . '%');
                    })
                    ->orWhere('estado', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('hora_inicio', 'asc')
            ->paginate(10)
            ->appends($request->query());


        return view('agenda_hoy_medico', compact('citas', 'search'));
    }

    // Próximas citas
    public function proximas_citas(Request $request)
    {

        // Obtener el ID del médico autenticado
        $medicoId = Auth::user()->medico->id;

        $hoy = Carbon::today();
        $search = $request->input('search', '');

        // Obtener las citas del médico autenticado
        $citas = Cita::with('paciente.user')
            ->where('id_medico', $medicoId)
            ->whereDate('fecha', '>', $hoy)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('paciente.user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%');
                    })
                    ->orWhere('fecha', 'like', '%' . $search . '%')
                    ->orWhere('estado', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->paginate(10)
            ->appends($request->query());


        return view('proximas_citas_medico', compact('citas', 'search'));
    }

    //Mostrar formulario para crear historial médico
    public function realizar_cita($id)
    {
        // Obtener el ID del médico autenticado
        $medicoId = Auth::user()->medico->id;

        // Buscar la cita por ID y asegurarse de que pertenece al médico autenticado
        $cita = Cita::where('id', $id)
            ->with('paciente.user')
            ->where('id_medico', $medicoId)
            ->where('estado', 'pendiente')
            ->firstOrFail();

        // Obtener el paciente relacionado
        $paciente = $cita->paciente;

        return view('historial.crear_historial', compact('cita', 'paciente'));
    }

    
    //  Guardar historial médico y marcar cita como realizada
    
    public function guardar_historial(Request $request, $id)
    {
        // Validar los datos
        $request->validate([
            'diagnostico' => 'required|string|min:10',
            'tratamiento' => 'required|string|min:10'
        ]);

        // Obtener la cita
        $medicoId = Auth::user()->medico->id;
        $cita = Cita::where('id', $id)
            ->where('id_medico', $medicoId)
            ->where('estado', 'pendiente')
            ->firstOrFail();

        // Crear el historial médico
        Historial::create([
            'id_paciente' => $cita->id_paciente,
            'fecha' => now()->toDateString(),
            'diagnostico' => $request->diagnostico,
            'tratamiento' => $request->tratamiento
        ]);

        // Marcar la cita como realizada
        $cita->update(['estado' => 'realizada']);

        return redirect()
            ->route('medico.agenda_hoy')
            ->with('exito', 'Historial médico creado y cita marcada como realizada.');
    }

    //Marcar como cancelada
    public function cancelar_cita($id)
    {
        $medicoId = Auth::user()->medico->id;

        $cita = Cita::where('id', $id)
            ->where('id_medico', $medicoId)
            ->where('estado', 'pendiente')
            ->firstOrFail();

        $cita->estado = 'cancelada';
        $cita->save();

        return back()->with('exito', 'Cita cancelada correctamente');
    }

    
    // Ver lista de pacientes del médico autenticado
    
    public function ver_pacientes(Request $request)
    {
        $medicoId = Auth::user()->medico->id;
        $search = $request->input('search', '');

        // Obtener los pacientes únicos del médico (por citas)
        $pacientes = Paciente::with('user')
            ->whereHas('citas', function ($query) use ($medicoId) {
                $query->where('id_medico', $medicoId);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%')
                            ->orWhere('dni', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhere('telefono', 'like', '%' . $search . '%');
                });
            })
            ->distinct()
            ->paginate(10)
            ->appends($request->query());

        return view('medico.ver_pacientes', compact('pacientes', 'search'));
    }

    
    // Ver historiales de un paciente específico (médico)
     
    public function ver_historiales_paciente($paciente_id)
    {
        $medicoId = Auth::user()->medico->id;
        $paciente = Paciente::findOrFail($paciente_id);

        // Verificar que el médico tiene citas con este paciente
        $tieneCitas = Cita::where('id_medico', $medicoId)
            ->where('id_paciente', $paciente_id)
            ->exists();

        if (!$tieneCitas) {
            abort(403, 'No tienes permiso para ver este paciente');
        }

        $historiales = Historial::where('id_paciente', $paciente_id)
            ->orderBy('fecha', 'desc')
            ->paginate(6);

        return view('medico.ver_historiales_paciente', compact('paciente', 'historiales'));
    }

    //funcion para ver detalles del paciente
    public function ver_detalle_historial_paciente($historial_id)
    {
        $medicoId = Auth::user()->medico->id;
        $historial = Historial::with('paciente')->findOrFail($historial_id);

        // Verificar que el médico tiene citas con este paciente
        $tieneCitas = Cita::where('id_medico', $medicoId)
            ->where('id_paciente', $historial->id_paciente)
            ->exists();

        if (!$tieneCitas) {
            abort(403, 'No tienes permiso para ver este historial');
        }

        $esMedico = true;
        return view('historial.detalle_historial', compact('historial', 'esMedico'));
    }


  
     // Ver recetas de un paciente específico (médico)
     
    public function ver_recetas_paciente($paciente_id)
    {
        $medicoId = Auth::user()->medico->id;
        $paciente = Paciente::findOrFail($paciente_id);

        // Verificar que el médico tiene citas con este paciente
        $tieneCitas = Cita::where('id_medico', $medicoId)
            ->where('id_paciente', $paciente_id)
            ->exists();

        if (!$tieneCitas) {
            abort(403, 'No tienes permiso para ver este paciente');
        }

        $recetas = Receta::where('id_paciente', $paciente_id)
            ->with('medico.user')
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('medico.ver_recetas_paciente', compact('paciente', 'recetas'));
    }

    
    // Ver detalle de una receta específica (médico)
     
    public function ver_detalle_receta_paciente($receta_id)
    {
        $medicoId = Auth::user()->medico->id;
        $receta = Receta::with(['medico.user', 'paciente'])->findOrFail($receta_id);

        // Verificar que el médico tiene citas con este paciente
        $tieneCitas = Cita::where('id_medico', $medicoId)
            ->where('id_paciente', $receta->id_paciente)
            ->exists();

        if (!$tieneCitas) {
            abort(403, 'No tienes permiso para ver esta receta');
        }

        $esMedico = true;
        return view('receta.detalle_receta', compact('receta', 'esMedico'));
    }

    
    // Generar horarios disponibles
     
    private function generarHorarios()
    {
        $horarios = [];

        for ($h = 8; $h < 18; $h++) {
            $horarios[] = sprintf('%02d:00', $h);
            $horarios[] = sprintf('%02d:30', $h);
        }
        return $horarios;
    }

    
    // Mostrar formulario para modificar cita (médico)
     
    public function modificar_cita(Request $request, $id)
    {
        $medicoId = Auth::user()->medico->id;

        // Buscar la cita y verificar que pertenece al médico autenticado
        $cita = Cita::where('id', $id)
            ->where('id_medico', $medicoId)
            ->with('paciente.user')
            ->firstOrFail();

        // Fecha seleccionada o actual
        $fecha = $request->fecha ?? $cita->fecha;

        // Generar horarios base
        $horarios = $this->generarHorarios();

        // Obtener citas del mismo médico ese día
        $citasOcupadas = Cita::where('id_medico', $cita->id_medico)
            ->where('fecha', $fecha)
            ->where('estado', 'pendiente')
            ->where('id', '!=', $cita->id) // excluimos esta cita
            ->get();

        // Eliminar horas ocupadas
        foreach ($citasOcupadas as $ocupada) {

            $inicio = strtotime($ocupada->hora_inicio);
            $fin = strtotime($ocupada->hora_fin);

            foreach ($horarios as $key => $hora) {

                $horaTS = strtotime($hora);

                if ($horaTS >= $inicio && $horaTS < $fin) {
                    unset($horarios[$key]);
                }
            }
        }

        return view('medico.modificar_cita', compact('cita', 'horarios', 'fecha'));
    }

    
    //  Actualizar cita (médico)
     
    public function actualizar_cita(Request $request, $id)
    {
        $medicoId = Auth::user()->medico->id;

        // Validar datos
        $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required'
        ]);

        $cita = Cita::where('id', $id)
            ->where('id_medico', $medicoId)
            ->firstOrFail();

        // Calcular hora_fin (30 minutos después de hora_inicio)
        $horaFin = Carbon::createFromFormat('H:i', $request->hora_inicio)->addMinutes(30)->format('H:i');

        // Actualizar
        $cita->update([
            'fecha' => $request->fecha,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $horaFin
        ]);

        return redirect()
            ->route('medico.ver_citas_medico')
            ->with('exito', 'Cita actualizada correctamente');
    }

    
    // Mostrar formulario para crear receta para un paciente
    
    public function crear_receta($paciente_id)
    {
        $medicoId = Auth::user()->medico->id;

        // Verificar que el paciente tiene al menos una cita con este médico
        $paciente = Paciente::with('user')
            ->whereHas('citas', function ($query) use ($medicoId) {
                $query->where('id_medico', $medicoId);
            })
            ->findOrFail($paciente_id);

        return view('receta.crear_receta', compact('paciente'));
    }

    
    // Guardar receta para un paciente
     
    public function guardar_receta(Request $request, $paciente_id)
    {
        $medicoId = Auth::user()->medico->id;

        // Validar datos
        $request->validate([
            'nombre_receta' => 'required|string|min:5|max:255',
            'comentario' => 'required|string|min:10'
        ]);

        // Verificar que el paciente tiene al menos una cita con este médico
        $paciente = Paciente::whereHas('citas', function ($query) use ($medicoId) {
            $query->where('id_medico', $medicoId);
        })
        ->findOrFail($paciente_id);

        // Crear la receta
        Receta::create([
            'id_paciente' => $paciente_id,
            'id_medico' => $medicoId,
            'nombre_receta' => $request->nombre_receta,
            'comentario' => $request->comentario
        ]);

        return redirect()
            ->route('medico.paciente.recetas', $paciente_id)
            ->with('exito', 'Receta creada correctamente');
    }
}

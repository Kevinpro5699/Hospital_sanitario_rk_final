<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cita;
use App\Models\Medico;
use Carbon\Carbon;

class CitaController extends Controller
{
    public function create(Request $request)
    {
        $horarios = $this->generarHorarios();
        $fecha = $request->fecha;
        $id_medico = $request->id_medico;

        // Cargar médicos para el select
        $medicos = Medico::with('user')->get();

        if ($fecha && $id_medico) {

            // filtramos por MÉDICO, no por paciente
            $citas = Cita::where('id_medico', $id_medico)
                ->where('fecha', $fecha)
                ->where('estado', 'pendiente')
                ->get();

            foreach ($citas as $cita) {
                $inicioCita = strtotime($cita->hora_inicio);
                $finCita    = strtotime($cita->hora_fin);

                foreach ($horarios as $key => $hora) {
                    $horaTimestamp = strtotime($hora);

                    if ($horaTimestamp >= $inicioCita && $horaTimestamp < $finCita) {
                        unset($horarios[$key]);
                    }
                }
            }
        }

        return view('pedir_cita', compact('horarios', 'fecha', 'medicos', 'id_medico'));
    }


    public function guardar_cita(Request $request)
    {
        //Validacion de los datos
        $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'id_medico' => 'required|exists:medicos,id'
        ]);

        // Validar que la fecha no sea fin de semana o festivo
        $fecha = Carbon::parse($request->fecha);

        // Bloquear sábados y domingos
        if ($fecha->isWeekend()) {
            return back()->withErrors([
                'fecha' => 'No se pueden pedir citas en fin de semana'
            ]);
        }

        // Bloquear festivos
        $festivos = [
            '2026-01-01',
            '2026-01-06',
            '2026-04-03',
            '2026-05-01',
        ];

        // Comprobar si la fecha es festivo
        if (in_array($fecha->format('Y-m-d'), $festivos)) {
            return back()->withErrors([
                'fecha' => 'No se pueden pedir citas en días festivos'
            ]);
        }

        //Hora inicio(Proviene del formulario)
        $hora_inicio = $request->hora_inicio;

        //Hora fin automática(30 minutos despues de la hora inicio)
        $hora_fin = date('H:i', strtotime($hora_inicio . '+30 minutes'));

        //Comprobar el solapamiento de las citas y las horas
        $solapamiento = Cita::where('id_paciente', Auth::user()->paciente->id)
            ->where('fecha', $request->fecha)
            ->where('estado', 'pendiente')
            ->where(function ($query) use ($hora_inicio, $hora_fin) {
                $query->where('hora_inicio', '<', $hora_fin)
                    ->where('hora_fin', '>', $hora_inicio);
            })
            ->exists();

        if ($solapamiento) {
            return redirect()
                ->back()
                ->withErrors(['hora_inicio' => 'Ya tienes una cita en ese horario']);
        }

        Cita::create([
            'id_paciente' => Auth::user()->paciente->id,
            'id_medico'   => $request->id_medico,
            'fecha'       => $request->fecha,
            'hora_inicio' => $hora_inicio,
            'hora_fin'    => $hora_fin,
            'estado'      => 'pendiente'
        ]);

        return redirect()
            ->route('paciente.cita.crear')
            ->with('exito', 'Cita creada correctamente');
    }

    /***Generador de horarios */
    private function generarHorarios()
    {
        $horarios = [];

        for ($h = 8; $h < 18; $h++) {
            $horarios[] = sprintf('%02d:00', $h);
            $horarios[] = sprintf('%02d:30', $h);
        }
        return $horarios;
    }

    /***Función para ver TODAS las citas */
    public function ver_citas(Request $request)
    {
        // Actualizar estados automáticamente query generado por IA
        Cita::where('estado', 'pendiente')
            ->where(function ($query) {
                $query->where('fecha', '<', today())
                    ->orWhere(function ($q) {
                        $q->where('fecha', today())
                            ->where('hora_fin', '<', now()->format('H:i'));
                    });
            })
            ->update(['estado' => 'realizada']);


        //Muestra las citas del paciente autenticado
        $pacienteId = Auth::user()->paciente->id;
        $search = $request->input('search', '');

        $citas = Cita::with('medico.user')
            ->where('id_paciente', $pacienteId)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('medico.user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%');
                    })
                    ->orWhere('fecha', 'like', '%' . $search . '%')
                    ->orWhere('estado', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('ver_citas', compact('citas', 'search'));
    }

    /**Citas de hoy */
    public function citasHoy(Request $request)
    {
        $pacienteId = Auth::user()->paciente->id;
        $hoy = Carbon::today();
        $search = $request->input('search', '');

        $citas = Cita::with('medico.user')
            ->where('id_paciente', $pacienteId)
            ->whereDate('fecha', $hoy)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('medico.user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%');
                    })
                    ->orWhere('estado', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('hora_inicio', 'asc')
            ->paginate(10)
            ->appends($request->query());

        return view('paciente.citas_hoy', compact('citas', 'search'));
    }

    /**Próximas citas */
    public function proximasCitas(Request $request)
    {
        $pacienteId = Auth::user()->paciente->id;
        $hoy = Carbon::today();
        $search = $request->input('search', '');

        $citas = Cita::with('medico.user')
            ->where('id_paciente', $pacienteId)
            ->whereDate('fecha', '>', $hoy)
            ->where('estado', 'pendiente')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('medico.user', function ($subQuery) use ($search) {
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

        return view('paciente.proximas_citas', compact('citas', 'search'));
    }

    /**Todas las citas */
    public function todasLasCitas(Request $request)
    {
        // Actualizar estados automáticamente
        Cita::where('estado', 'pendiente')
            ->where(function ($query) {
                $query->where('fecha', '<', today())
                    ->orWhere(function ($q) {
                        $q->where('fecha', today())
                            ->where('hora_fin', '<', now()->format('H:i'));
                    });
            })
            ->update(['estado' => 'realizada']);

        $pacienteId = Auth::user()->paciente->id;
        $search = $request->input('search', '');

        $citas = Cita::with('medico.user')
            ->where('id_paciente', $pacienteId)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('medico.user', function ($subQuery) use ($search) {
                        $subQuery->where('nombre', 'like', '%' . $search . '%')
                            ->orWhere('apellidos', 'like', '%' . $search . '%');
                    })
                    ->orWhere('fecha', 'like', '%' . $search . '%')
                    ->orWhere('estado', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('paciente.todas_citas', compact('citas'));
    }


    /**Modificar cita */
    public function modificar_cita(Request $request, $id)
    {
        $cita = Cita::with('medico')
            ->where('id', $id)
            ->where('id_paciente', Auth::user()->paciente->id)
            ->where('estado', 'pendiente')
            ->firstOrFail();

        // Bloqueo 24h
        $fechaHoraCita = Carbon::parse($cita->fecha . ' ' . $cita->hora_inicio);
        $limite = now()->addHours(24);

        if ($fechaHoraCita->isPast() || $fechaHoraCita->lessThan($limite)) {
            return redirect()
                ->route('paciente.citas')
                ->withErrors([
                    'modificar' => 'No se puede modificar citas con menos de 24 horas de antelación o citas pasadas'
                ]);
        }

        // Fecha seleccionada o actual
        $fecha = $request->fecha ?? $cita->fecha;

        // Generar horarios base
        $horarios = $this->generarHorarios();

        // Obtener citas del mismo médico ese día
        $citasOcupadas = Cita::where('id_medico', $cita->id_medico)
            ->where('fecha', $fecha)
            ->where('estado', 'pendiente')
            ->where('id', '!=', $cita->id) // EXCLUIMOS ESTA CITA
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

        return view('modificar_cita', compact('cita', 'horarios', 'fecha'));
    }

    /***Actulizar la cita */

    public function actualizar_cita(Request $request, $id)
    {
        //Validacion de datos
        $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required'
        ]);

        $cita = Cita::where('id', $id)
            ->where('id_paciente', Auth::user()->paciente->id)
            ->where('estado', 'pendiente')
            ->FirstOrFail();

        //Hora inicio(Proviene del formulario)
        $hora_inicio = $request->hora_inicio;
        $hora_fin = date('H:i', strtotime($hora_inicio . '+ 30 minutes'));

        // comprobar solapamiento EXCLUYENDO esta cita
        $solapamiento = Cita::where('id_paciente', Auth::user()->paciente->id)
            ->where('fecha', $request->fecha)
            ->where('estado', 'pendiente')
            ->where('id', '!=', $cita->id)
            ->where(function ($query) use ($hora_inicio, $hora_fin) {
                $query->where('hora_inicio', '<', $hora_fin)
                    ->where('hora_fin', '>', $hora_inicio);
            })
            ->exists();

        if ($solapamiento) {
            return back()->withErrors([
                'hora_inicio' => 'Ya tienes otra cita en ese horario'
            ]);
        }

        $cita->update([
            'fecha' => $request->fecha,
            'hora_inicio' => $hora_inicio,
            'hora_fin' => $hora_fin
        ]);

        return redirect()
            ->route('paciente.citas')
            ->with('exito', 'Cita modificada correctamente');
    }

    /**Cancelar cita */
    public function cancelar($id)
    {
        $cita = Cita::Where('id', $id)
            ->where('id_paciente', Auth::user()->paciente->id)
            ->firstOrFail(); // Asegura que la cita pertenece al paciente autenticado

        $cita->estado = 'cancelada';
        $cita->save();

        return redirect()
            ->route('paciente.citas')
            ->with('exito', 'Cita cancelada correctamente');
    }


}

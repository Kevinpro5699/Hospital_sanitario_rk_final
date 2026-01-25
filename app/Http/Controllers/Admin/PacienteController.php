<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PacienteController 
{

    //función para ver pacientes 
    public function ver_pacientes(Request $request)
    {
        $query = Paciente::with(['user' => function ($q) {
            $q->withTrashed();
        }]);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('user', function ($q) use ($buscar) {
                $q->where('nombre', 'like', '%' . $buscar . '%')
                  ->orWhere('apellidos', 'like', '%' . $buscar . '%')
                  ->orWhere('dni', 'like', '%' . $buscar . '%');
            });
        }

        $pacientes = $query->paginate(10);

        return view('ver_pacientes', compact('pacientes'));
    }

    //función de modificar paciente
    public function modificar_paciente($id)
    {

        //Obtener el paciente con su usuario asociado, incluso si el usuario ha sido eliminado
        $paciente = Paciente::with(['user' => function ($q) {
            $q->withTrashed();
        }])->findOrFail($id);
        //retornar la vista de modificar paciente con los datos del paciente
        return view('modificar_paciente', compact('paciente'));
    }

    //función de actualizar paciente
    public function actualizar_paciente(Request $request, $id)
    {

        //Obtener el paciente con su usuario asociado, incluso si el usuario ha sido eliminado
        $paciente = Paciente::with(['user' => function ($q) {
            $q->withTrashed();
        }])->findOrFail($id);

        $user = $paciente->user;

        $user->update([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'dni' => $request->dni,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password //si no se proporciona una nueva contraseña, mantener la existente
        ]);

        $paciente->update([
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion
        ]);

        return redirect()->route('pacientes.ver')
            ->with('exito', 'Paciente actualizado correctamente.');
    }

    //función eliminar paciente
    public function eliminar_paciente($id)
    {

        //Obtener el paciente con su usuario asociado, incluso si el usuario ha sido eliminado
        $paciente = Paciente::with(['user' => function ($q) {
            $q->withTrashed();
        }])->findOrFail($id);

        $paciente->delete(); // Soft delete del paciente

        $paciente->user->delete();



        return redirect()->route('pacientes.ver')
            ->with('exito', 'Paciente eliminado correctamente.');
    }

    //funcion de ver pacientes eliminados
    public function ver_pacientes_eliminados(Request $request)
    {
        $query = Paciente::onlyTrashed()
            ->with(['user' => function ($query) {
                $query->withTrashed();
            }]);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('user', function ($q) use ($buscar) {
                $q->where('nombre', 'like', '%' . $buscar . '%')
                  ->orWhere('apellidos', 'like', '%' . $buscar . '%')
                  ->orWhere('dni', 'like', '%' . $buscar . '%');
            });
        }

        $pacientes = $query->paginate(10);

        return view('pacientes_eliminados', compact('pacientes'));
    }

    //función de restaurar paciente
    public function restaurar_paciente($id)
    {
        $paciente = Paciente::onlyTrashed()->findOrFail($id);

        // Restaurar paciente
        $paciente->restore();

        // Restaurar usuario asociado
        if ($paciente->user()->withTrashed()->exists()) {
            $paciente->user()->withTrashed()->restore();
        }

        return redirect()->back()
            ->with('exito', 'Paciente restaurado correctamente');
    }
}

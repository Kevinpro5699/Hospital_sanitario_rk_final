<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medico;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MedicoController 
{
    public function create()
    {
        return view('crear_medico');
    }

    //funcion de validar DNI
    private function ValidarDni($dni)
    {
        $numero = substr($dni, 0, 8);
        $letra = substr($dni, -1);

        $letras = 'TRWAGMYFPDXBNJZSQVHLCK';

        return $letra === $letras[$numero % 23];
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'dni' => [
                'required',
                'regex:/^[0-9]{8}[A-Z]$/',
                'unique:users,dni'
            ],
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'especialidad' => 'required|string|max:255',
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'apellidos.required' => 'Los apellidos son obligatorios',
            'dni.required' => 'El dni es obligatorio',
            'dni.regex' => 'El DNI debe tener 8 números y una letra mayúscula',
            'dni.unique' => 'Este DNI ya está registrado',
            'email.required' => 'El correo es obligatorio',
            'email.email' => 'El correo no tiene un formato válido',
            'email.unique' => 'Este correo ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres'
        ]);

        if (!$this->ValidarDni($request->dni)) {
            return back()
                ->withErrors(['dni' => 'La letra de dni no es correcta'])
                ->withInput();
        }


        //crear usuario y medico
        $user = User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'dni' => strtoupper($request->dni),
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => 'médico'
        ]);

        Medico::create([
            'user_id' => $user->id,
            'especialidad' => $request->especialidad,
            'telefono' => $request->telefono
        ]);

        //función para redirigir al formulario de creación de médicos con mensaje de éxito
        return redirect()->route('medico.create')
            ->with('exito', 'Registro completado correctamente.Ya puedes iniciar sesión.');
    }

    //funcíon para ver los medicos
    public function ver_medicos(Request $request)
    {
        $query = Medico::with(['user' => function ($q) {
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

        $medicos = $query->paginate(10);
        return view('ver_medicos', compact('medicos'));
    }

    //función de modificar médico
    public function modificar_medico($id)
    {
        //Obtener el médico con su usuario asociado, incluso si el usuario ha sido eliminado
        $medico = Medico::with(['user' => function ($q) {
            $q->withTrashed();
        }])->findOrFail($id);
        return view('modificar_medico', compact('medico'));
    }

    //función de actualizar médico
    public function actualizar_medico(Request $request, $id)
    {
        //Obtener el médico con su usuario asociado, incluso si el usuario ha sido eliminado
        $medico = Medico::with(['user' => function ($q) {
            $q->withTrashed();
        }])->findOrFail($id);

        $user = $medico->user;

        $user->update([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'dni' => $request->dni,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password
        ]);

        $medico->update([
            'especialidad' => $request->especialidad,
            'telefono' => $request->telefono
        ]);

        return redirect()->route('medicos.ver')
            ->with('exito', 'Medico actualizado correctamente.');
    }

    //función de eliminar médico 
    public function eliminar_medico($id)
    {

        //Obtener el médico con su usuario asociado, incluso si el usuario ha sido eliminado
        $medico = Medico::with(['user' => function ($q) {
            $q->withTrashed();
        }])->findOrFail($id);


        $medico->delete(); // Soft delete del médico


        return redirect()->route('medicos.ver')
            ->with('exito', 'Medico eliminado correctamente.');
    }

    //funcion de ver médicos eliminados
    public function ver_medicos_eliminados(Request $request)
    {
        $query = Medico::onlyTrashed()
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

        $medicos = $query->paginate(10);

        return view('medicos_eliminados', compact('medicos'));
    }

    //función de restaurar médico
    public function restaurar_medico($id)
    {
        $medico = Medico::onlyTrashed()->findOrFail($id);

        $medico->restore();

        if ($medico->user()->withTrashed()->exists()) {
            $medico->user()->withTrashed()->restore();
        }

        return redirect()->back()
            ->with('exito', 'Médico restaurado correctamente');
    }
}

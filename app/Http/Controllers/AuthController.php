<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController 
{
    //
    public function showLogin()
    {
        return view('auth.login');
    }

    //funcion de login 
    public function login(Request $request)
    {
        $request->validate([
            'dni' => 'required|string',
            'password' => 'required',
        ], [
            'dni.required' => 'El dni es obligatorio',
            'password' => 'La contraseña es obligatoria'
        ]);

        // Buscar usuario incluyendo eliminados
        $user = User::withTrashed()
            ->where('dni', $request->dni)
            ->first();

        // No existe o está desactivado
        if (!$user || $user->deleted_at !== null) {
            return back()->withErrors([
                'dni' => 'Este usuario está desactivado o no existe',
            ]);
        }

        // Autenticación normal solo para activos
        if (Auth::attempt([
            'dni' => $request->dni,
            'password' => $request->password,
            'deleted_at' => null
        ])) {

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'dni' => 'Credenciales incorrectas',
        ]);
    }

    //función de logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    //función de mostrar la vista del registro
    public function mostrarRegistro()
    {
        return view('auth.registrarse');
    }

    //funcion de validar DNI
    private function ValidarDni($dni)
    {
        $numero = substr($dni, 0, 8);
        $letra = substr($dni, -1);

        $letras = 'TRWAGMYFPDXBNJZSQVHLCK';

        return $letra === $letras[$numero % 23];
    }

    //función del registro de usuarios-pacientes

    public function registro(Request $request)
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
            'fecha_nacimiento' => 'required|date',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255'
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

        $user = User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'dni' => strtoupper($request->dni),
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => 'paciente'
        ]);

        Paciente::create([
            'user_id' => $user->id,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion
        ]);

        Auth::login($user);

        return redirect()->route('login')
            ->with('exito', 'Registro completado correctamente.Ya puedes iniciar sesión.');
    }
}

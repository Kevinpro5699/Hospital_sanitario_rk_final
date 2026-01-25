@extends('layouts.publico')

@section('title','Login')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
@endsection

@section('content')  

<body class="bg-light">

<div class="h-100 d-flex justify-content-center pt-2 pt-md-0 align-items-md-center">

    <div class="card shadow w-100" style="max-width: 765px;">
        <div class="card-body p-4">

            
            <div class="text-center mb-3">
                <img src="{{ asset('img/logo_Raul_y_Kevin.jpeg') }}" height="64" class="mb-2">
                <h4 class="mb-1">Inicio de sesión</h4>
                <small class="text-muted">Acceso al sistema</small>
            </div>

            <!-- ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('exito'))
                <div class="alert alert-success text-center">
                    {{ session('exito')}}
                </div>
            @endif

            
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Dni</label>
                    <input type="text"
                           name="dni"
                           class="form-control form-control-lg"
                           placeholder="12345678A"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <input type="password"
                           name="password"
                           class="form-control form-control-lg"
                           placeholder="••••••••"
                           required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    Entrar
                </button>
            </form>
            <br>
            <a href="{{ url('/registrarse') }}">No tienes una cuenta registrate aquí.</a>
        </div>
    </div>

</div>

@endsection


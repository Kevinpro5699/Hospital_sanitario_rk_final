@extends('layouts.publico')

@section('title','Registro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
@endsection

@section('content')

<div class="h-100 d-flex justify-content-center pt-2 pt-md-0 align-items-md-center">

    <div class="card shadow w-100" style="max-width: 765px;">
        <div class="card-body p-4">

            
            <div class="text-center mb-3">
                <img src="{{ asset('img/logo_Raul_y_Kevin.jpeg') }}" height="64" class="mb-2">
                <h4 class="mb-1">Registro</h4>
                <small class="text-muted">Crear nueva cuenta</small>
            </div>

            <!-- ERRORES -->
            @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

          
            <form method="POST" action="{{route('registro')}}">
                @csrf
                <label class="form-label">Nombre</label>
                <input type="text"
                    name="nombre"
                    class="form-control @error('nombre') is-invalid @enderror"
                    value="{{ old('nombre') }}">

                @error('nombre')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror


                <div class="mb-3">
                    <label class="form-label">Apellidos</label>
                    <input type="text" name="apellidos"
                        class="form-control @error('apellidos') is-invalid @enderror"
                        value="{{ old('apellidos') }}">

                    @error('apellidos')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento"
                        class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                        value="{{ old('fecha_nacimiento') }}">

                    @error('fecha_nacimiento')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Dni</label>
                    <input type="text" name="dni"
                        class="form-control @error('dni') is-invalid @enderror"
                        value="{{ old('dni') }}">

                    @error('dni')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono"
                        class="form-control @error('telefono') is-invalid @enderror"
                        value="{{ old('telefono') }}">

                    @error('telefono')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion"
                        class="form-control @error('direccion') is-invalid @enderror"
                        value="{{ old('direccion') }}">

                    @error('direccion')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">

                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror">

                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>


                <button type="submit" class="btn btn-dark w-100">
                    Registrar
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a>
            </div>

        </div>
    </div>

</div>

@endsection
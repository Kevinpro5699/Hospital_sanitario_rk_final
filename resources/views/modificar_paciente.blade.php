@extends('layouts.privado')

@section('content')
<div class="container-fluid py-4">
    
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-0"><i class="bi bi-pencil-square"></i> Editar Paciente</h1>
            <p class="text-muted mt-1">Actualice los datos del paciente</p>
        </div>
    </div>

    <!-- Mensajes de error -->
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <strong>Errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('paciente.actualizar', $paciente->id) }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label fw-500">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror"
                            value="{{ $paciente->user->nombre }}" required>
                        @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="apellidos" class="form-label fw-500">Apellidos</label>
                        <input type="text" name="apellidos" id="apellidos" class="form-control @error('apellidos') is-invalid @enderror"
                            value="{{ $paciente->user->apellidos }}" required>
                        @error('apellidos')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="dni" class="form-label fw-500">DNI</label>
                        <input type="text" name="dni" id="dni" class="form-control @error('dni') is-invalid @enderror"
                            value="{{ $paciente->user->dni }}" required>
                        @error('dni')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-500">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ $paciente->user->email }}" required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha_nacimiento" class="form-label fw-500">Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                            value="{{ $paciente->fecha_nacimiento }}" required>
                        @error('fecha_nacimiento')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label fw-500">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-control"
                            value="{{ $paciente->telefono }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-500">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Dejar en blanco para no cambiarla">
                        <small class="text-muted">Solo si deseas cambiarla</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="direccion" class="form-label fw-500">Dirección</label>
                        <input type="text" name="direccion" id="direccion" class="form-control"
                            value="{{ $paciente->direccion }}">
                    </div>
                </div>

                
                <div class="row mt-4">
                    <div class="col-12 d-flex gap-2 justify-content-end">
                        <a href="{{ route('pacientes.ver') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar cambios
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-label {
        color: #333;
        margin-bottom: 0.5rem;
    }
    
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endsection
@extends('layouts.privado')

@section('title', 'Crear Receta')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">💊 Crear Receta Médica</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5>Paciente: <strong>{{ $paciente->user->nombre }} {{ $paciente->user->apellidos }}</strong></h5>
                        <p class="text-muted">
                            <i class="bi bi-id-card"></i> DNI: {{ $paciente->user->dni }} | 
                            <i class="bi bi-envelope"></i> Email: {{ $paciente->user->email }}
                        </p>
                    </div>

                    <hr>

                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Errores encontrados:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form action="{{ route('medico.receta.guardar', $paciente->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre_receta" class="form-label">
                                <i class="bi bi-prescription2"></i> Nombre de la Receta *
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('nombre_receta') is-invalid @enderror" 
                                id="nombre_receta" 
                                name="nombre_receta" 
                                placeholder="Ej: Antibiótico para infección"
                                value="{{ old('nombre_receta') }}"
                                required>
                            @error('nombre_receta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="comentario" class="form-label">
                                <i class="bi bi-chat-left-text"></i> Indicaciones/Descripción *
                            </label>
                            <textarea 
                                class="form-control @error('comentario') is-invalid @enderror" 
                                id="comentario" 
                                name="comentario" 
                                rows="6"
                                placeholder="Describe los medicamentos, dosis, duración del tratamiento y cualquier indicación importante..."
                                required>{{ old('comentario') }}</textarea>
                            @error('comentario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle"></i> Proporciona detalles completos sobre los medicamentos y su administración
                            </small>
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <a href="{{ route('medico.paciente.recetas', $paciente->id) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Guardar Receta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

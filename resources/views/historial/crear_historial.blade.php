@extends('layouts.privado')

@section('title', 'Crear Historial Médico')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">📋 Crear Historial Médico</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5>Paciente: <strong>{{ $paciente->user->nombre }} {{ $paciente->user->apellidos }}</strong></h5>
                        <p class="text-muted">DNI: {{ $paciente->user->dni }}</p>
                    </div>

                    <hr>

                    <form action="{{ route('medico.historial.guardar', $cita->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="diagnostico" class="form-label">Diagnóstico</label>
                            <textarea class="form-control @error('diagnostico') is-invalid @enderror" 
                                      id="diagnostico" 
                                      name="diagnostico" 
                                      rows="4"
                                      placeholder="Describe el diagnóstico del paciente..."
                                      required>{{ old('diagnostico') }}</textarea>
                            @error('diagnostico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tratamiento" class="form-label">Tratamiento</label>
                            <textarea class="form-control @error('tratamiento') is-invalid @enderror" 
                                      id="tratamiento" 
                                      name="tratamiento" 
                                      rows="4"
                                      placeholder="Describe el tratamiento recomendado..."
                                      required>{{ old('tratamiento') }}</textarea>
                            @error('tratamiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Guardar Historial
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

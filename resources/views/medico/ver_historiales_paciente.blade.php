@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">📋 Historial medico de {{ $paciente->user->nombre }} {{ $paciente->user->apellidos }}</h4>
        </div>
        <div class="card-body">
            <p class="text-muted mb-0">
                <strong>DNI:</strong> {{ $paciente->user->dni }} | 
                <strong>Email:</strong> {{ $paciente->user->email }}
            </p>
        </div>
    </div>

    @if($historiales->isEmpty())
    <div class="alert alert-info" role="alert">
        <i class="bi bi-info-circle"></i>
        <strong>Sin registros:</strong> Este paciente no tiene historiales médicos registrados aún.
    </div>
    @else
    <div class="row">
        @foreach($historiales as $historial)
        <div class="col-md-6 col-lg-12 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($historial->fecha)->format('d/m/Y') }}
                            </h5>
                        </div>
                        <div class="col-auto">
                            <small class="text-light">
                                {{ \Carbon\Carbon::parse($historial->fecha)->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-stethoscope"></i> Diagnóstico
                            </h6>
                            <p class="card-text">
                                {{ $historial->diagnostico }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-capsule"></i> Tratamiento
                            </h6>
                            <p class="card-text">
                                {{ $historial->tratamiento }}
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($historial->fecha)->diffForHumans() }}
                        </small>
                        <a href="{{ route('medico.historial.detalle', $historial->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i> Ver Detalle
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Información adicional -->
    <div class="mt-4">
        <p class="text-muted">
            <i class="bi bi-info-circle"></i>
            <strong>Total de registros:</strong> {{ $historiales->total() }} historial(es) registrado(s).
        </p>
    </div>

    <!-- Paginación -->
    <div class="mt-4">
        {{ $historiales->links('pagination::bootstrap-4') }}
    </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('medico.pacientes') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
@endsection

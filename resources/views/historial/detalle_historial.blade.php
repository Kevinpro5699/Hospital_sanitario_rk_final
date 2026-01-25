@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-12">
            <h2 class="mb-0">
                <i class="bi bi-calendar3"></i> Historial del {{ \Carbon\Carbon::parse($historial->fecha)->format('d \d\e M\a\t\c\h Y') }}
            </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Detalles del Historial Médico</h5>
                        </div>
                        <div class="col-auto">
                            <small class="text-light">
                                {{ \Carbon\Carbon::parse($historial->fecha)->format('d/m/Y') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Diagnóstico -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-stethoscope"></i> Diagnóstico
                        </h6>
                        <div class="alert alert-light border border-primary">
                            <p class="card-text mb-0">{{ $historial->diagnostico }}</p>
                        </div>
                    </div>

                    <hr>

                    <!-- Tratamiento -->
                    <div class="mb-3">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-capsule"></i> Tratamiento
                        </h6>
                        <div class="alert alert-light border border-success">
                            <p class="card-text mb-0">{{ $historial->tratamiento }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="bi bi-clock"></i> Registrado el {{ $historial->created_at->format('d/m/Y H:i') }}
                        <br>
                        <i class="bi bi-hourglass-split"></i> {{ \Carbon\Carbon::parse($historial->fecha)->diffForHumans() }}
                    </small>
                </div>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">Información del Historial</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Fecha de la Cita</label>
                        <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($historial->fecha)->format('d/m/Y') }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Fecha de Registro</label>
                        <p class="mb-0"><strong>{{ $historial->created_at->format('d/m/Y H:i') }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Última Actualización</label>
                        <p class="mb-0"><strong>{{ $historial->updated_at->format('d/m/Y H:i') }}</strong></p>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small d-block mb-1">ID del Historial</label>
                        <p class="mb-0"><code>{{ $historial->id }}</code></p>
                    </div>
                </div>
            </div>

            
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">Información del Paciente</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1">
                        <strong>{{ $historial->paciente->user->nombre }} {{ $historial->paciente->user->apellidos }}</strong>
                    </p>
                    <small class="text-muted">
                        <i class="bi bi-envelope"></i> {{ $historial->paciente->user->email }}
                    </small>
                </div>
            </div>

            
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">Acciones</h6>
                </div>
                <div class="card-body">
                    <button onclick="window.print()" class="btn btn-primary btn-sm w-100 mb-2">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                    @if(isset($esMedico) && $esMedico)
                        <a href="{{ route('medico.paciente.historiales', $historial->id_paciente) }}" class="btn btn-secondary btn-sm w-100">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    @else
                        <a href="{{ route('paciente.historiales') }}" class="btn btn-secondary btn-sm w-100">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .btn, .container-fluid, a[href*="paciente.historiales"] {
            display: none;
        }
    }

    .card {
        transition: box-shadow 0.3s ease;
    }

    .card-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
    }

    .card-text {
        line-height: 1.6;
        color: #495057;
    }
</style>
@endsection

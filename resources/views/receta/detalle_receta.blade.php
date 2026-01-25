@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-12">
            <h2 class="mb-0">
                <i class="bi bi-prescription2"></i> {{ $receta->nombre_receta }}
            </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Detalles de la Receta</h5>
                        </div>
                        <div class="col-auto">
                            <small class="text-light">
                                {{ \Carbon\Carbon::parse($receta->created_at)->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-stethoscope"></i> Médico Prescriptor
                        </h6>
                        <div class="row">
                            <div class="col-md-8">
                                @if($receta->medico && $receta->medico->user)
                                    <p class="mb-1">
                                        <strong class="fs-5">{{ $receta->medico->user->nombre }} {{ $receta->medico->user->apellidos }}</strong>
                                    </p>
                                    <p class="mb-0 text-muted">
                                        <i class="bi bi-briefcase"></i> {{ $receta->medico->especialidad }}
                                    </p>
                                @else
                                    <p class="text-muted">Información del médico no disponible</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr>

                   
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-capsule"></i> Nombre de la Receta
                        </h6>
                        <p class="card-text fs-5">{{ $receta->nombre_receta }}</p>
                    </div>

                    
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-chat-left-text"></i> Indicaciones
                        </h6>
                        <div class="alert alert-light border">
                            <p class="card-text mb-0">{{ $receta->comentario }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="bi bi-hourglass-split"></i> {{ \Carbon\Carbon::parse($receta->created_at)->diffForHumans() }}
                    </small>
                </div>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">Información de la Receta</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Fecha de Creación</label>
                        <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($receta->created_at)->format('d/m/Y H:i') }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Última Actualización</label>
                        <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($receta->updated_at)->format('d/m/Y H:i') }}</strong></p>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small d-block mb-1">ID de Receta</label>
                        <p class="mb-0"><code>{{ $receta->id }}</code></p>
                    </div>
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
                        <a href="{{ route('medico.paciente.recetas', $receta->id_paciente) }}" class="btn btn-secondary btn-sm w-100">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    @else
                        <a href="{{ route('paciente.recetas') }}" class="btn btn-secondary btn-sm w-100">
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
        .btn, .container-fluid, a[href*="paciente.recetas"] {
            display: none;
        }
    }

    .card {
        transition: box-shadow 0.3s ease;
    }

    .card-header {
        background: linear-gradient(135deg, #198754 0%, #157347 100%) !important;
    }

    .card-text {
        line-height: 1.6;
        color: #495057;
    }
</style>
@endsection

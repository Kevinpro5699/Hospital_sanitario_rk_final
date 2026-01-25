@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-8">
            <h2 class="mb-0">Mis Recetas Médicas</h2>
            <small class="text-muted">Visualiza todas tus recetas médicas prescritas</small>
        </div>
    </div>

    @if(session('exito'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('exito') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($recetas->isEmpty())
    <div class="alert alert-info" role="alert">
        <i class="bi bi-info-circle"></i>
        <strong>Sin recetas:</strong> No tienes recetas médicas registradas aún.
    </div>
    @else
    <div class="row">
        @foreach($recetas as $receta)
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm receta-card">
                
                <div class="card-header bg-success text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-prescription2"></i> {{ $receta->nombre_receta }}
                            </h5>
                        </div>
                        <div class="col-auto">
                            <small class="text-light">
                                {{ \Carbon\Carbon::parse($receta->created_at)->format('d/m/Y') }}
                            </small>
                        </div>
                    </div>
                </div>

                
                <div class="card-body">
                    
                    <div class="mb-3 pb-3 border-bottom">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-stethoscope"></i> Médico Prescriptor
                        </h6>
                        @if($receta->medico && $receta->medico->user)
                            <p class="mb-1">
                                <strong>{{ $receta->medico->user->nombre }} {{ $receta->medico->user->apellidos }}</strong>
                            </p>
                            <small class="text-muted">
                                <i class="bi bi-briefcase"></i> {{ $receta->medico->especialidad }}
                            </small>
                        @else
                            <p class="text-muted">Información del médico no disponible</p>
                        @endif
                    </div>

                    
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-chat-left-text"></i> Indicaciones
                        </h6>
                        <p class="card-text">
                            {{ $receta->comentario }}
                        </p>
                    </div>

                    
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($receta->created_at)->diffForHumans() }}
                        </small>
                        <a href="{{ route('paciente.receta.detalle', $receta->id) }}" class="btn btn-sm btn-success">
                            <i class="bi bi-eye"></i> Ver Detalle
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    
    <div class="mt-4">
        <p class="text-muted">
            <i class="bi bi-info-circle"></i>
            <strong>Total de recetas:</strong> {{ $recetas->total() }} receta(s) registrada(s).
        </p>
    </div>

    <!-- Paginación -->
    <div class="d-flex justify-content-center mt-4">
        {{ $recetas->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

<style>
    .receta-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .receta-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15) !important;
    }

    .card-header {
        background: linear-gradient(135deg, #198754 0%, #157347 100%) !important;
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-text {
        line-height: 1.6;
        color: #495057;
    }

    .card-title {
        font-weight: 600;
    }
</style>
@endsection

@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-8">
            <h2 class="mb-0">Mi Historial Médico</h2>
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

    @if($historiales->isEmpty())
    <div class="alert alert-info" role="alert">
        <i class="bi bi-info-circle"></i>
        <strong>Sin registros:</strong> No tienes historiales médicos registrados aún.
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
                        <a href="{{ route('paciente.historial.detalle', $historial->id) }}" class="btn btn-sm btn-primary">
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
    <div class="d-flex justify-content-center mt-4">
        {{ $historiales->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
    }

    .card-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-text {
        line-height: 1.6;
        color: #495057;
    }
</style>
@endsection

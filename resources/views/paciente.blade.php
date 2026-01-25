@extends('layouts.privado')

@section('content')
<div class="container mt-4">
   
    <h4 class="mb-1">
        👤 {{ auth()->user()->nombre }} {{ auth()->user()->apellidos }}
    </h4>
    
    <p class="text-muted mb-4">
        Panel de paciente — resumen de actividad
    </p>

    
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-day fs-2 text-primary"></i>
                    <h4>{{ $citasHoy }}</h4>
                    <small>Citas hoy</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check fs-2 text-success"></i>
                    <h4>{{ $proximasCitas }}</h4>
                    <small>Próximas citas</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-check-circle fs-2 text-info"></i>
                    <h4>{{ $realizadas }}</h4>
                    <small>Realizadas</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-x-circle fs-2 text-danger"></i>
                    <h4>{{ $canceladas }}</h4>
                    <small>Canceladas</small>
                </div>
            </div>
        </div>

    </div>

    
    <div class="row mt-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark-medical fs-2 text-warning"></i>
                    <h4 class="mt-2">{{ $misRecetas }}</h4>
                    <small>Mis recetas</small>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('paciente.recetas') }}" class="btn btn-sm btn-success w-100">Ver recetas</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history fs-2 text-secondary"></i>
                    <h4 class="mt-2">{{ $misHistoriales }}</h4>
                    <small>Mi historial médico</small>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('paciente.historiales') }}" class="btn btn-sm btn-info w-100">Ver historial</a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
@extends('layouts.privado')

@section('title', 'Dashboard Administrador')

@section('content')
<div class="container mt-4">

    <h4 class="mb-1">📊 Panel Administrativo</h4>
    <p class="text-muted mb-4">Resumen general del sistema</p>

    
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge fs-2 text-primary"></i>
                    <h4>{{ $medicosActivos }}</h4>
                    <small>Médicos activos</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-person-x fs-2 text-danger"></i>
                    <h4>{{ $medicosEliminados }}</h4>
                    <small>Médicos desactivados</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-people fs-2 text-success"></i>
                    <h4>{{ $pacientesActivos }}</h4>
                    <small>Pacientes activos</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-person-dash fs-2 text-warning"></i>
                    <h4>{{ $pacientesEliminados }}</h4>
                    <small>Pacientes desactivados</small>
                </div>
            </div>
        </div>

    </div>

    
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">📈 Estadísticas generales</h5>
            <canvas id="graficoDashboard"></canvas>
        </div>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('graficoDashboard');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Médicos activos', 'Médicos desactivados', 'Pacientes activos', 'Pacientes desactivados'],
        datasets: [{
            label: 'Cantidad',
            data: [
                {{ $medicosActivos }},
                {{ $medicosEliminados }},
                {{ $pacientesActivos }},
                {{ $pacientesEliminados }}
            ],
            backgroundColor: [
                '#0d6efd',
                '#dc3545',
                '#198754',
                '#f55872'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

@endsection

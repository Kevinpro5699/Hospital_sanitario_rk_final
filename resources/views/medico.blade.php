@extends('layouts.privado')

@section('title', 'Panel Médico')


@section('content')
<div class="container mt-4">

    <h4 class="mb-1">
        👨‍⚕️ Dr. {{ auth()->user()->nombre }} {{ auth()->user()->apellidos }}
    </h4>

    <p class="text-muted mb-4">
        Panel médico — resumen de actividad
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

    
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">📊 Estado de citas</h5>
            <canvas id="graficoMedico"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('graficoMedico');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Hoy', 'Próximas', 'Realizadas', 'Canceladas'],
        datasets: [{
            data: [
                '{{ $citasHoy }}',
                '{{ $proximasCitas }}',
                '{{ $realizadas }}',
                '{{ $canceladas }}'
            ],
            backgroundColor: [
                '#0d6efd',
                '#198754',
                '#0dcaf0',
                '#dc3545'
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

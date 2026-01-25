@extends('layouts.privado')

@section('title', 'Asignar cita')

@section('content')
<link rel="stylesheet" href="{{ asset('css/citas.css') }}">

<div class="cita-container">
    
    <div class="cita-header">
        <h1><i class="bi bi-calendar-check"></i> Asignar Cita Médica</h1>
        <p>Selecciona un médico, fecha y hora disponible</p>
    </div>

    <!-- Mensaje de exito-->
    @if (session('exito'))
    <div class="alert alert-custom alert-success">
        <i class="bi bi-check-circle"></i>
        {{ session('exito') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-custom alert-danger">
        <i class="bi bi-exclamation-circle"></i>
        <strong>Errores encontrados:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    
    <div class="form-section fade-in">
        <h4 class="form-section-title">
            <i class="bi bi-1-circle"></i> Paso 1: Selecciona Médico y Fecha
        </h4>

        <form method="GET" action="{{ route('paciente.cita.crear') }}" id="formSelectMedicoFecha">
            
            <div class="form-group">
                <label for="id_medico"><i class="bi bi-person-badge"></i> Médico</label>
                <select
                    name="id_medico"
                    id="id_medico"
                    class="form-control doctor-select"
                    onchange="verificarYEnviarFormulario()"
                    required>
                    <option value="">-- Selecciona un médico --</option>
                    @foreach($medicos as $medico)
                    <option value="{{ $medico->id }}"
                        {{ ($id_medico == $medico->id) ? 'selected' : '' }}>
                        Dr. {{ $medico->user->nombre }} {{ $medico->user->apellidos }}
                        <span class="text-muted">({{ $medico->especialidad }})</span>
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="fecha"><i class="bi bi-calendar-event"></i> Fecha</label>
                <input
                    type="date"
                    name="fecha"
                    id="fecha"
                    class="form-control"
                    value="{{ $fecha ?? '' }}"
                    onchange="verificarYEnviarFormulario()"
                    required>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle"></i> Selecciona una fecha de lunes a viernes (no festivos)
                </small>
            </div>

        </form>
    </div>

    
    @if($fecha && $id_medico)
    <div class="form-section slide-up">
        <h4 class="form-section-title">
            <i class="bi bi-2-circle"></i> Paso 2: Selecciona Hora Disponible
        </h4>

        <form method="POST" action="{{ route('paciente.cita.guardar') }}" id="formGuardarCita">
            @csrf

            <input type="hidden" name="fecha" value="{{ $fecha }}">
            <input type="hidden" name="id_medico" value="{{ $id_medico }}">

            <!-- Información de la selección -->
            <div class="info-card">
                <div class="info-card-title">
                    <i class="bi bi-info-circle"></i> Resumen de tu cita
                </div>
                @php
                    $medicoSeleccionado = $medicos->find($id_medico);
                @endphp
                <div class="info-item">
                    <span class="info-label">Médico:</span>
                    <span class="info-value">Dr. {{ $medicoSeleccionado->user->nombre }} {{ $medicoSeleccionado->user->apellidos }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Especialidad:</span>
                    <span class="info-value">{{ $medicoSeleccionado->especialidad }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y - l') }}</span>
                </div>
            </div>

            <div class="form-group">
                <label for="hora_inicio"><i class="bi bi-clock"></i> Hora de la Cita</label>
                <select name="hora_inicio" id="hora_inicio" class="form-control" required>
                    <option value="">-- Selecciona una hora disponible --</option>
                    @forelse($horarios as $hora)
                        <option value="{{ $hora }}">
                            {{ $hora }} - {{ \Carbon\Carbon::createFromFormat('H:i', $hora)->addMinutes(30)->format('H:i') }}
                        </option>
                    @empty
                        <option value="" disabled>
                            No hay horas disponibles para este médico en esta fecha
                        </option>
                    @endforelse
                </select>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle"></i> La duración de cada cita es de 30 minutos
                </small>
            </div>

            
            <div class="btn-group-cita">
                <button type="submit" class="btn-cita-primary">
                    <i class="bi bi-check-circle"></i> Confirmar Cita
                </button>
                <a href="{{ route('paciente.citas') }}" class="btn-cita-back">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </form>
    </div>
    @endif

    
    @if(!($fecha && $id_medico))
    <div style="margin-top: 25px;">
        <a href="{{ route('paciente.citas') }}" class="btn-cita-back">
            <i class="bi bi-arrow-left"></i> Volver a mis Citas
        </a>
    </div>
    @endif

</div>

<script>
    // Flatpickr para validar fechas
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#fecha", {
            dateFormat: "Y-m-d",
            minDate: new Date(new Date().getTime() + 24 * 60 * 60 * 1000),
            disable: [
                function(date) {
                    return (date.getDay() === 0 || date.getDay() === 6);
                },
                "2026-01-01",
                "2026-01-06",
                "2026-05-01"
            ],
            locale: {
                firstDayOfWeek: 1
            }
        });
    });

    // Función para verificar y enviar formulario solo cuando ambos campos estén completos
    function verificarYEnviarFormulario() {
        const medico = document.getElementById('id_medico').value;
        const fecha = document.getElementById('fecha').value;
        
        if (medico && fecha) {
            // Ambos campos están completos, envía el formulario
            mostrarCargando();
            document.getElementById('formSelectMedicoFecha').submit();
        }
    }

    // Mostrar indicador de carga
    function mostrarCargando() {
        const form = document.getElementById('formSelectMedicoFecha');
        if (form) {
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'alert alert-custom alert-warning mt-3';
            loadingDiv.innerHTML = '<i class="bi bi-hourglass-split loading-spinner"></i> Cargando horarios disponibles...';
            form.parentElement.insertBefore(loadingDiv, form.nextSibling);
        }
    }
</script>
@endsection
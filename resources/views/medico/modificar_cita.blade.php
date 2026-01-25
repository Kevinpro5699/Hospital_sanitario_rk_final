@extends('layouts.privado')

@section('title', 'Modificar cita')

@section('content')
<link rel="stylesheet" href="{{ asset('css/citas.css') }}">

<div class="cita-container">
    
    <div class="cita-header">
        <h1><i class="bi bi-pencil-square"></i> Modificar Cita Médica</h1>
        <p>Actualiza la fecha u hora de la cita</p>
    </div>

    <!-- ALERTAS -->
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

    
    <div class="form-section">
        <h4 class="form-section-title">
            <i class="bi bi-person-badge"></i> Datos del Paciente
        </h4>

        <div class="info-card">
            <div class="info-card-title">
                <i class="bi bi-person-vcard"></i>
                {{ $cita->paciente->user->nombre }} {{ $cita->paciente->user->apellidos }}
            </div>

            <div class="info-item">
                <span class="info-label">DNI:</span>
                <span class="info-value">{{ $cita->paciente->user->dni }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $cita->paciente->user->email }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">Teléfono:</span>
                <span class="info-value">{{ $cita->paciente->user->telefono ?? 'No registrado' }}</span>
            </div>
        </div>
    </div>

    
    <div class="form-section">
        <h4 class="form-section-title">
            <i class="bi bi-info-circle"></i> Detalles de la Cita Actual
        </h4>

        <div class="info-card current-appointment">
            <div class="info-item">
                <span class="info-label">Fecha Actual:</span>
                <span class="info-value">
                    <i class="bi bi-calendar-event"></i>
                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y - l') }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Hora Actual:</span>
                <span class="info-value">
                    <i class="bi bi-clock"></i>
                    {{ $cita->hora_inicio }} - {{ $cita->hora_fin }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Estado:</span>
                <span class="info-value">
                    <span class="badge bg-warning">{{ ucfirst($cita->estado) }}</span>
                </span>
            </div>
        </div>
    </div>

    
    <div class="form-section fade-in">
        <h4 class="form-section-title">
            <i class="bi bi-1-circle"></i> Paso 1: Nueva Fecha
        </h4>

        <form method="GET" action="{{ route('medico.cita.modificar', $cita->id) }}" id="formSelectFecha">
            <div class="form-group">
                <label for="fecha"><i class="bi bi-calendar-event"></i> Selecciona Nueva Fecha</label>
                <input
                    type="date"
                    name="fecha"
                    id="fecha"
                    class="form-control"
                    value="{{ request('fecha') ?? $cita->fecha }}"
                    onchange="document.getElementById('formSelectFecha').submit()"
                    required>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle"></i> Selecciona una fecha de lunes a viernes (no festivos)
                </small>
            </div>
        </form>
    </div>

    
    @if(request('fecha'))
    <div class="form-section slide-up">
        <h4 class="form-section-title">
            <i class="bi bi-2-circle"></i> Paso 2: Nueva Hora
        </h4>

        <form method="POST" action="{{ route('medico.cita.actualizar', $cita->id) }}" id="formActualizarCita">
            @csrf

            <input type="hidden" name="fecha" value="{{ request('fecha') }}">

            
            <div class="info-card">
                <div class="info-card-title">
                    <i class="bi bi-arrow-repeat"></i> Resumen de Cambios
                </div>
                <div class="info-item">
                    <span class="info-label">Nueva Fecha:</span>
                    <span class="info-value">
                        <i class="bi bi-calendar-event"></i>
                        {{ \Carbon\Carbon::parse(request('fecha'))->format('d/m/Y - l') }}
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Paciente:</span>
                    <span class="info-value">{{ $cita->paciente->user->nombre }} {{ $cita->paciente->user->apellidos }}</span>
                </div>
            </div>

            <div class="form-group">
                <label for="hora_inicio"><i class="bi bi-clock"></i> Nueva Hora</label>
                <select name="hora_inicio" id="hora_inicio" class="form-control" required>
                    <option value="">-- Selecciona una hora disponible --</option>

                    @forelse($horarios as $hora)
                    <option value="{{ $hora }}"
                        {{ $hora == $cita->hora_inicio ? 'selected' : '' }}>
                        {{ $hora }} - {{ \Carbon\Carbon::createFromFormat('H:i', $hora)->addMinutes(30)->format('H:i') }}
                    </option>
                    @empty
                    <option value="" disabled>
                        No hay horas disponibles para esta fecha
                    </option>
                    @endforelse
                </select>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle"></i> La duración de cada cita es de 30 minutos
                </small>
            </div>

            
            <div class="btn-group-cita">
                <button type="submit" class="btn-cita-success">
                    <i class="bi bi-check-circle"></i> Guardar Cambios
                </button>
                <a href="{{ route('medico.ver_citas_medico') }}" class="btn-cita-back">
                    <i class="bi bi-arrow-left"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
    @endif

    
    @if(!request('fecha'))
    <div style="margin-top: 25px;">
        <a href="{{ route('medico.ver_citas_medico') }}" class="btn-cita-back">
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
            minDate: "today",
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

        // Capturar el cambio de fecha en el input (sin depender de flatpickr)
        const fechaInput = document.getElementById('fecha');
        if (fechaInput) {
            fechaInput.addEventListener('change', function() {
                if (this.value) {
                    mostrarCargandoModificar();
                    document.getElementById('formSelectFecha').submit();
                }
            });
        }
    });

    // Mostrar indicador de carga
    function mostrarCargandoModificar() {
        const form = document.getElementById('formSelectFecha');
        if (form) {
            // Remover cargas previas
            const prevAlert = form.parentElement.querySelector('.alert-loading');
            if (prevAlert) prevAlert.remove();

            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'alert alert-custom alert-warning mt-3 alert-loading';
            loadingDiv.innerHTML = '<i class="bi bi-hourglass-split" style="display:inline-block; margin-right:8px;"></i> Cargando horarios disponibles...';
            form.parentElement.insertBefore(loadingDiv, form.nextSibling);
        }
    }
</script>

@endsection

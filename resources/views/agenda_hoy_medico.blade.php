@extends('layouts.privado')

@section('title', 'Agenda de hoy')

@section('content')
<div class="container mt-4">

    <div class="mb-4">
        <h3 class="mb-3">📅 Agenda de Hoy</h3>
        
        <div class="btn-group" role="group">
            <a href="{{ route('medico.agenda_hoy') }}" class="btn btn-primary active">
                <i class="bi bi-calendar-day"></i> Hoy
            </a>
            <a href="{{ route('medico.proximas_citas') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar-check"></i> Próximas
            </a>
            <a href="{{ route('medico.ver_citas_medico') }}" class="btn btn-outline-primary">
                <i class="bi bi-list"></i> Todas
            </a>
        </div>
    </div>

    @if($citas->isEmpty())
    <div class="alert alert-info">
        No tienes citas para hoy.
    </div>
    @else

    @if(session('exito'))
    <div class="alert alert-success">
        {{ session('exito') }}
    </div>
    @endif

    <div class="mb-3">
        <form method="GET" action="{{ route('medico.agenda_hoy') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="🔍 Buscar por paciente, DNI o estado..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="{{ route('medico.agenda_hoy') }}" class="btn btn-secondary">Limpiar</a>
        </form>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Hora</th>
                <th>Paciente</th>
                <th>DNI</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody id="tableBody">
            @foreach($citas as $cita)
            <tr class="search-row">
                <td>
                    {{ $cita->hora_inicio }} - {{ $cita->hora_fin }}
                </td>

                <td class="search-paciente">
                    {{ $cita->paciente->user->nombre }}
                    {{ $cita->paciente->user->apellidos }}
                </td>

                <td class="search-dni">
                    {{ $cita->paciente->user->dni }}
                </td>

                <td class="search-estado">
                    @if($cita->estado == 'pendiente')
                    <span class="badge bg-warning text-dark">Pendiente</span>
                    @elseif($cita->estado == 'realizada')
                    <span class="badge bg-success">Realizada</span>
                    @elseif($cita->estado == 'cancelada')
                    <span class="badge bg-danger">Cancelada</span>
                    @endif
                </td>

                <td>
                    @if($cita->estado == 'pendiente')
                    <div class="d-flex gap-2" style="flex-wrap: wrap;">
                        <!-- REALIZAR -->
                        <a href="{{ route('medico.cita_realizada', $cita->id) }}"
                            class="btn btn-success btn-sm flex-grow-1" style="min-width: 100px;">
                            <i class="bi bi-check-circle"></i> Realizada
                        </a>

                        <!-- MODIFICAR -->
                        <a href="{{ route('medico.cita.modificar', $cita->id) }}"
                            class="btn btn-warning btn-sm flex-grow-1" style="min-width: 100px;">
                            <i class="bi bi-pencil"></i> Modificar
                        </a>

                        <!-- CANCELAR -->
                        <form action="{{ route('medico.cita_cancelada', $cita->id) }}"
                            method="POST"
                            style="flex-grow: 1; min-width: 100px;"
                            onsubmit="return confirm('¿Cancelar esta cita?')">
                            @csrf
                            <button class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                        </form>
                    </div>
                    @else
                    @endif

                    <div class="d-flex gap-2 mt-2" style="flex-wrap: wrap;">
                        <!-- VER HISTORIAL (independiente del estado) -->
                        <a href="{{ route('medico.paciente.historiales', $cita->id_paciente) }}"
                            class="btn btn-info btn-sm flex-grow-1" style="min-width: 100px;">
                            <i class="bi bi-file-text"></i> Historial
                        </a>

                        <!-- VER RECETAS (independiente del estado) -->
                        <a href="{{ route('medico.paciente.recetas', $cita->id_paciente) }}"
                            class="btn btn-secondary btn-sm flex-grow-1" style="min-width: 100px;">
                            <i class="bi bi-prescription2"></i> Recetas
                        </a>
                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="d-flex justify-content-center mt-4">
        {{ $citas->links() }}
    </div>

    @endif

</div>

@endsection
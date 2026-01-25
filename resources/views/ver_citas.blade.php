@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="mb-4">
        <h2 class="mb-3">📅 Gestión de Citas</h2>

        <div class="btn-group" role="group">
            <a href="{{ route('paciente.citas.hoy') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar-day"></i> Citas de Hoy
            </a>
            <a href="{{ route('paciente.citas.proximas') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar-check"></i> Próximas Citas
            </a>
            <a href="{{ route('paciente.citas.todas') }}" class="btn btn-primary active">
                <i class="bi bi-list"></i> Todas las Citas
            </a>
        </div>
    </div>

    @if(session('exito'))
    <div class="alert alert-success">
        {{ session('exito') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="mb-3">
        <form method="GET" action="{{ route('paciente.citas.todas') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="🔍 Buscar por médico, especialidad o estado..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
            @if($search)
                <a href="{{ route('paciente.citas.todas') }}" class="btn btn-secondary">Limpiar</a>
            @endif
        </form>
    </div>

    @if($citas->isEmpty())
    <div class="alert alert-info">
        No tienes citas registradas.
    </div>
    @else
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Médico</th>
                <th>Especialidad</th>
                <th>Fecha</th>
                <th>Hora inicio</th>
                <th>Hora fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach($citas as $cita)
            <tr class="search-row">
                <td class="search-medico">
                    @if($cita->medico)
                    Dr. {{ $cita->medico->user->nombre }} {{ $cita->medico->user->apellidos }}
                    @else
                    <span class="text-muted">Sin asignar</span>
                    @endif
                </td>

                <td class="search-especialidad">
                    {{ $cita->medico->especialidad ?? '—' }}
                </td>
                <td>{{ $cita->fecha }}</td>
                <td>{{ $cita->hora_inicio }}</td>
                <td>{{ $cita->hora_fin }}</td>
                <td class="search-estado">
                    @if($cita->estado === 'pendiente')
                    <span class="badge bg-warning text-dark">Pendiente</span>
                    @elseif($cita->estado === 'cancelada')
                    <span class="badge bg-danger">Cancelada</span>
                    @elseif($cita->estado === 'realizada')
                    <span class="badge bg-success">Realizada</span>
                    @endif
                </td>
                <td>
                    @if($cita->estado === 'pendiente')
                    <div class="d-flex gap-2" style="flex-wrap: wrap;">

                        <a href="{{ route('paciente.cita.modificar', $cita->id) }}"
                            class="btn btn-warning btn-sm flex-grow-1" style="min-width: 100px;">
                            <i class="bi bi-pencil"></i> Modificar
                        </a>

                        <form action="{{ route('paciente.cita.cancelar', $cita->id) }}"
                            method="POST"
                            onsubmit="return confirm('¿Seguro quieres cancelar la cita?')"
                            style="flex-grow: 1; min-width: 100px;">
                            @csrf
                            <button class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                        </form>

                    </div>
                    @else
                    <span class="text-muted">—</span>
                    @endif
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="d-flex justify-content-center mt-4">
            {{ $citas->links('pagination::bootstrap-4') }}
        </div>

    @endif
</div>
@endsection
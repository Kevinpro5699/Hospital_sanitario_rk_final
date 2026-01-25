@extends('layouts.privado')

@section('title', 'Citas pendientes')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Citas pendientes</h2>

    @if(session('exito'))
    <div class="alert alert-success">{{ session('exito') }}</div>
    @endif

    @if($citas->isEmpty())
        <div class="alert alert-info">No hay citas pendientes.</div>
    @else
    
    <div class="mb-3">
        <form method="GET" action="{{ route('medico.ver_citas_pendientes') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="🔍 Buscar por paciente, fecha o estado..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="{{ route('medico.ver_citas_pendientes') }}" class="btn btn-secondary">Limpiar</a>
        </form>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Paciente</th>
                <th>Fecha</th>
                <th>Hora inicio</th>
                <th>Hora fin</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach($citas as $cita)
            <tr class="search-row">
                <td class="search-paciente">{{ optional($cita->paciente->user)->nombre ?? 'N/D' }} {{ optional($cita->paciente->user)->apellidos ?? '' }}</td>
                <td class="search-fecha">{{ $cita->fecha }}</td>
                <td>{{ $cita->hora_inicio }}</td>
                <td>{{ $cita->hora_fin }}</td>
                <td class="search-estado">
                    <span class="badge bg-warning text-dark">Pendiente</span>
                </td>
                <td>
                    <form action="{{ route('medico.cita.asignar', $cita->id) }}" method="POST" onsubmit="return confirm('Asignar esta cita a mí?')">
                        @csrf
                        <button class="btn btn-primary btn-sm">Asignar a mí</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection

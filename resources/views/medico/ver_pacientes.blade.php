@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="mb-4">
        <h2 class="mb-3">👥 Mis Pacientes</h2>
    </div>

    @if($pacientes->isEmpty())
    <div class="alert alert-info">
        No tienes pacientes registrados aún.
    </div>
    @else

    @if(session('exito'))
    <div class="alert alert-success">
        {{ session('exito') }}
    </div>
    @endif

    <div class="mb-3">
        <form method="GET" action="{{ route('medico.pacientes') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="🔍 Buscar por nombre, DNI, email o teléfono..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="{{ route('medico.pacientes') }}" class="btn btn-secondary">Limpiar</a>
        </form>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>DNI</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach($pacientes as $paciente)
            <tr class="search-row">
                <td class="search-nombre">
                    <strong>{{ $paciente->user->nombre }} {{ $paciente->user->apellidos }}</strong>
                </td>
                <td class="search-dni">{{ $paciente->user->dni }}</td>
                <td class="search-email">{{ $paciente->user->email }}</td>
                <td class="search-telefono">{{ $paciente->telefono ?? '—' }}</td>
                <td>
                    <div class="d-flex gap-2" style="flex-wrap: wrap;">
                        <!-- Ver Historial -->
                        <a href="{{ route('medico.paciente.historiales', $paciente->id) }}"
                            class="btn btn-info btn-sm flex-grow-1" style="min-width: 100px;">
                            <i class="bi bi-file-text"></i> Historial
                        </a>
                        
                        <!-- Ver Recetas -->
                        <a href="{{ route('medico.paciente.recetas', $paciente->id) }}"
                            class="btn btn-success btn-sm flex-grow-1" style="min-width: 100px;">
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
        {{ $pacientes->links('pagination::bootstrap-4') }}
    </div>

    @endif
</div>

@endsection

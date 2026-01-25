@extends('layouts.privado')

@section('content')
<div class="container-fluid py-4">
    
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-0"><i class="bi bi-person-x"></i> Pacientes Desactivados</h1>
            <p class="text-muted mt-1">Lista de pacientes eliminados que pueden ser restaurados</p>
        </div>
    </div>

    <!-- Mensajes de exito -->
    @if(session('exito'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('exito') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <strong>Errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Buscador -->
    <div class="mb-4 row">
        <div class="col-md-8">
            <div class="input-group">
                <form method="GET" action="{{ route('pacientes.eliminados') }}" class="w-100 d-flex gap-2">
                    <input type="text" name="buscar" class="form-control" placeholder="🔍 Buscar por nombre o DNI..."
                        value="{{ request('buscar') }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('pacientes.eliminados') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </form>
            </div>
        </div>
    </div>

    
    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if($pacientes->isEmpty())
            <div class="p-4">
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> No hay pacientes desactivados.
                </div>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4"><i class="bi bi-person"></i> Nombre</th>
                            <th>DNI</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacientes as $paciente)
                        <tr class="align-middle">
                            <td class="ps-4">
                                <div>
                                    <strong class="d-block">{{ $paciente->user->nombre }} {{ $paciente->user->apellidos }}</strong>
                                </div>
                            </td>
                            <td>
                                <code class="bg-light px-2 py-1 rounded">{{ $paciente->user->dni }}</code>
                            </td>
                            <td>
                                {{ $paciente->user->email }}
                            </td>
                            <td>
                                @if($paciente->telefono)
                                    {{ $paciente->telefono }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <form method="POST" action="{{ route('paciente.restaurar', $paciente->id) }}">
                                        @csrf
                                        <button class="btn btn-outline-success btn-sm"
                                            title="Restaurar paciente"
                                            data-bs-toggle="tooltip">
                                            <i class="bi bi-arrow-clockwise"></i> Restaurar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($pacientes->hasPages())
            <div class="d-flex justify-content-center p-4">
                {{ $pacientes->links('pagination::bootstrap-5') }}
            </div>
            @endif
            @endif
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .btn-group-sm .btn {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endsection
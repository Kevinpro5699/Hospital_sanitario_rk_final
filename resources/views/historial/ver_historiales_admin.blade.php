@extends('layouts.privado')

@section('content')
<div class="container mt-4">
    <div class="mb-4">
        <a href="{{ route('pacientes.ver') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver a pacientes
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">📋 Historial Médico de {{ $paciente->user->nombre }} {{ $paciente->user->apellidos }}</h4>
        </div>
        <div class="card-body">
            <p class="text-muted mb-0">
                <strong>DNI:</strong> {{ $paciente->user->dni }} | 
                <strong>Email:</strong> {{ $paciente->user->email }}
            </p>
        </div>
    </div>

    @if($historiales->isEmpty())
    <div class="alert alert-info">
        Este paciente no tiene historiales registrados.
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Diagnóstico</th>
                    <th>Tratamiento</th>
                </tr>
            </thead>
            <tbody>
                @foreach($historiales as $historial)
                <tr>
                    <td>
                        <strong>{{ \Carbon\Carbon::parse($historial->fecha)->format('d/m/Y') }}</strong>
                    </td>
                    <td>
                        {{ \Illuminate\Support\Str::limit($historial->diagnostico, 100, '...') }}
                    </td>
                    <td>
                        {{ \Illuminate\Support\Str::limit($historial->tratamiento, 100, '...') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('pacientes.ver') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
@endsection

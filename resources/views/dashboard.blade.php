@extends('layouts.privado')

@section('title', 'Dashboard Paciente')

@section('content')
<div style="margin:10px;">
    <h4>Bienvenido {{ auth()->user()->nombre }} {{ auth()->user()->apellidos }}</h4>
    <p>Panel de {{ auth()->user()->rol }}</p>
    
    <div class="dashboard-image-wrapper">
    <img class="dashboard-image"
         src="{{ asset('img/Elementos de salud organizados.png') }}"
         alt="Imagen de panel de inicio de salud" >
    </div>
</div>
@endsection



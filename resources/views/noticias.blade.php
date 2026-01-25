@extends('layouts.publico')

@section('title','Bienvenido')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/noticias.css') }}">
@endsection

@section('content')  

<div style="margin:10px;">
    <h1>Últimas Noticias</h1>
</div>


        <div class="news-container" style="margin:10px;">

            <div class="news-card">
                <img src="{{ asset('img/nueva_UCI.jpg') }}" alt="Nueva Unidad de Cuidados Intensivos">
                <div class="news-content">
                    <p class="date">Publicado: 15 de Enero 2025</p>
                    <h2>Inauguración de la Nueva Unidad de Cuidados Intensivos</h2>
                    <p>El hospital ha inaugurado una moderna UCI equipada con tecnología de última generación para mejorar la atención de pacientes críticos.</p>
                </div>
            </div>

            <div class="news-card">
                <img src="{{ asset('img/donacion_2025.jpg') }}" alt="Campaña de Donación de Sangre">
                <div class="news-content">
                    <p class="date">Publicado: 8 de Enero 2025</p>
                    <h2>Gran Éxito en la Campaña de Donación de Sangre</h2>
                    <p>Más de 300 personas participaron en la campaña anual de donación, superando todas las expectativas del equipo médico.</p>
                </div>
            </div>

            <div class="news-card">
                <img src="{{ asset('img/resonancia_magnetica.jpg') }}" alt="Nuevo Equipo de Resonancia Magnética">
                <div class="news-content">
                    <p class="date">Publicado: 2 de Enero 2025</p>
                    <h2>Nuevo Equipo de Resonancia Magnética de Alta Precisión</h2>
                    <p>El hospital incorpora un avanzado equipo de resonancia que permitirá diagnósticos más rápidos y precisos.</p>
                </div>
            </div>

        </div>

@endsection
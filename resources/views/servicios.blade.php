@extends('layouts.publico')

@section('title','Servicios')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/servicios.css') }}">
@endsection

@section('content')
  <div style="margin:10px;">
        <h1>Servicios del Hospital</h1>
        <section class="services">
            <div class="service">
                <img src="{{ asset('img/urgencias.jpeg') }}" alt="Urgencias" />
                <h2>Urgencias</h2>
                <p>Atención inmediata las 24 horas para emergencias médicas.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/consultas_externas.jpeg') }}" alt="Consultas Externas" />
                <h2>Consultas Externas</h2>
                <p>Especialidades médicas como cardiología, pediatría, ginecología y más.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/hospitalizacion.jpeg') }}" alt="Hospitalización" />
                <h2>Hospitalización</h2>
                <p>Habitaciones cómodas y atención integral para pacientes ingresados.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/cirugia.jpeg') }}" alt="Cirugía" />
                <h2>Cirugía</h2>
                <p>Quirófanos equipados para procedimientos de alta y baja complejidad.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/laboratorio_clinico.jpeg') }}" alt="Laboratorio Clínico" />
                <h2>Laboratorio Clínico</h2>
                <p>Pruebas diagnósticas rápidas y precisas.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/imagenologia.jpeg') }}" alt="Imagenología" />
                <h2>Imagenología</h2>
                <p>Radiografías, ecografías, resonancias y tomografías.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/farmacia.jpeg') }}" alt="Farmacia" />
                <h2>Farmacia</h2>
                <p>Dispensación de medicamentos y asesoría farmacéutica.</p>
            </div>
            <div class="service">
                <img src="{{ asset('img/rehabilitacion.jpeg') }}" alt="Rehabilitación" />
                <h2>Rehabilitación</h2>
                <p>Terapias físicas y ocupacionales para recuperación funcional.</p>
            </div>
        </section>
</div>
@endsection
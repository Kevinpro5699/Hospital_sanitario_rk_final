@extends('layouts.publico')

@section('title','Servicios')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/nosotros.css') }}">
@endsection

@section('content')
<div style="margin:10px;">
       <h1>Sobre Nosotros</h1>

        <p style="text-align:center; max-width:700px; margin:auto; margin-bottom:40px;">
            El <strong>Hospital Sanitario RK</strong> es un centro médico comprometido con la salud,
            la innovación y la atención personalizada. Nuestro objetivo es ofrecer servicios sanitarios
            de calidad, apoyados en tecnología avanzada y un equipo humano altamente cualificado.
        </p>

        <div class="creators">
            <div class="creator">
                <img src="{{ asset('img/equipo.jpg') }}" alt="Equipo médico">
                <h2>Equipo Médico</h2>
                <p>
                    Contamos con profesionales especializados en distintas áreas de la medicina,
                    dedicados a proporcionar una atención cercana, segura y eficaz a cada paciente.
                </p>
            </div>

            <div class="creator">
                <img src="{{ asset('img/instalaciones.jpg') }}" alt="Instalaciones del hospital">
                <h2>Nuestras Instalaciones</h2>
                <p>
                    El hospital dispone de instalaciones modernas y equipamiento de última generación,
                    diseñados para garantizar el bienestar, la comodidad y la seguridad de nuestros pacientes.
                </p>
            </div>
        </div>
</div>
@endsection


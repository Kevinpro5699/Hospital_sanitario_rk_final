@extends('layouts.publico')

@section('title','Bienvenido')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
@endsection

@section('content')

<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

  <div class="carousel-inner">

   
    <div class="carousel-item active">
      <div class="hero-slide" style="background-image:url('{{ asset('img/imagen_carrusel_1.webp') }}')">
        <div class="hero-overlay">
          <h1>Hospital Sanitario RK</h1>
          <p>Atención médica moderna, segura y profesional</p>

          <a href="{{ route('login') }}" class="btn btn-primary w-25">
            Solicitar cita
          </a>
        </div>
      </div>
    </div>

    
    <div class="carousel-item">
      <div class="hero-slide" style="background-image:url('{{ asset('img/imagen_carrusel_2.webp') }}')">
        <div class="hero-overlay">
          <h1>Especialistas certificados</h1>
          <p>Profesionales comprometidos con tu salud</p>
        </div>
      </div>
    </div>

   
    <div class="carousel-item">
      <div class="hero-slide" style="background-image:url('{{ asset('img/imagen_carrusel_3.webp') }}')">
        <div class="hero-overlay">
          <h1>Tecnología avanzada</h1>
          <p>Equipos médicos de última generación</p>
        </div>
      </div>
    </div>

  </div>

  
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>



<section class="container container-fluid py-5 text-center" style="background:#f4f8fb;">

  <h2 class="mb-5">Especialidades Médicas</h2>

  <div class="row">

    <div class="col-md-4 mb-4" ">
      <div class="card speciality-card" style="background-image: url('img/medicina_interna.png'); background-size: cover; background-position: center;">
        <i class="bi bi-heart-pulse text-danger"></i>
        <h5>Medicina Interna</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/pediatria.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-emoji-smile text-warning"></i>
        <h5>Pediatría</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/traumatologia.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-bandaid text-primary"></i>
        <h5>Traumatología</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/cardiologia.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-activity text-danger"></i>
        <h5>Cardiología</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/psiquiatria.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-journal-bookmark"></i>
        <h5>Psiquiatría</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/neurologia.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-cpu-fill text-secondary"></i>
        <h5>Neurología</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/oftamologia.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-eye-fill text-success"></i>
        <h5>Oftalmología</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/pediatria.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-droplet-half text-primary"></i>
        <h5>Dermatología</h5>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card speciality-card" style="background-image: url('img/entre_otras.jpeg'); background-size: cover; background-position: center;">
        <i class="bi bi-hospital text-dark"></i>
        <h5>Entre Otras</h5>
      </div>
    </div>

  </div>

</section>



<section class="container-fluid py-5">

  <h2 class="mb-5 text-center">Horarios</h2>

  <div class="row justify-content-center text-center g-4">

    
    <div class="col-md-4">
      <div class="schedule-card h-100">
        <i class="bi bi-activity text-white"></i>
        <h5>Urgencias</h5>
        <p>24 horas</p>
      </div>
    </div>

    
    <div class="col-md-4">
      <div class="schedule-card h-100">
        <i class="bi bi-calendar-week text-white"></i>
        <h5>Consultas</h5>
        <p>Lunes a Viernes<br>08:00 - 20:00</p>
      </div>
    </div>

   
    <div class="col-md-4">
      <div class="schedule-card h-100">
        <i class="bi bi-clock-history text-white"></i>
        <h5>Visitas</h5>
        <p>10:00 - 19:00</p>
      </div>
    </div>

  </div>

</section>


<section class="container-fluid py-5" style="background:#f4f8fb;">
  <h2 class="mb-4 text-center">Encuéntranos Aquí</h2>
  <p class="text-center mb-4" style="font-size:18px;"> Av. Gran Vía del Sureste, Madrid, España </p>
  <div class="d-flex justify-content-center">
    <div style="width:90%; max-width:900px; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.2);"> 
      <iframe width="100%" height="400" style="border:0;" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3037.474732780843!2d-3.608955!3d40.375094!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd422f0a7d0d9c7f%3A0x4b8f0e3b6d2f9b0!2sAv.%20Gran%20V%C3%ADa%20del%20Sureste%2C%20Madrid!5e0!3m2!1ses!2ses!4v1700000000000"> 
      </iframe> 
    </div>
  </div>
</section>
@endsection
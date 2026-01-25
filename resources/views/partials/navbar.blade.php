<header>
    <div class="left">
      <img class="logo" src="{{ asset('img/logo_Raul_y_Kevin.jpeg') }}" alt="Logo" />
    </div>

    <nav>
      <ul>
        <li><a href="{{ url('/')}}">Inicio</a></li>
        <li><a href="{{ url('/noticias')}}">Noticias</a></li>
        <li><a href="{{ url('/servicios')}}">Servicios</a></li>
        <li><a href="{{ url('/nosotros')}}">Nosotros</a></li>
      </ul>
    </nav>

    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
    </a>

  </header>

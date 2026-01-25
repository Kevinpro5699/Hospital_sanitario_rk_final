<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!--Flatpickr Bloquear sábados, domingos y festivos-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    @yield('styles')
</head>

<body>

    {{-- HEADER (MISMO ESTILO QUE PÚBLICO) --}}
    @include('partials.navbar-privado')

    <div class="d-flex">

        {{-- ASIDE SEGÚN ROL --}}
        @if(auth()->user()->rol === 'paciente')
        @include('partials.sidebar-paciente')

        @elseif(auth()->user()->rol === 'medico' || auth()->user()->rol === 'médico')
        @include('partials.sidebar-medico')

        @elseif(auth()->user()->rol === 'administrador')
        @include('partials.sidebar-admin')
        @endif

        {{-- CONTENIDO --}}
        <main class="flex-fill main-content">
            @yield('content')
        </main>



    </div>
    <footer>
        @include('partials.footer-privado')
    </footer>

    <script>
        // Toggle submenú de citas
        document.querySelectorAll('.menu-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.closest('.menu-item-with-submenu');
                parent.classList.toggle('active');
            });
        });
    </script>
</body>
</html>
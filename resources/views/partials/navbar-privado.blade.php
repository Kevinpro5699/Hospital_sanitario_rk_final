<header>
    <div class="left">
        <img class="logo img-fluid rounded shadow"" src="{{ asset('img/logo_Raul_y_Kevin.jpeg') }}" alt="Logo" />
    </div>

    <nav>
        <ul>
            <li class="text-white fw-bold">
                {{ ucfirst(auth()->user()->rol) }}
            </li>
        </ul>
    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
        </button>

    </form>
</header>
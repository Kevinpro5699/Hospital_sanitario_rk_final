<aside class="sidebar">
    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('dashboard') }}">
                <i class="bi bi-house-door"></i>
                <span>Inicio</span>
            </a>
        </li>

        <li>
            <a href="{{ route('medico.create') }}">
                <i class="bi bi-person-plus"></i>
                <span>Registrar médicos</span>
            </a>
        </li>

        <li>
            <a href="{{ route('medicos.ver') }}">
                <i class="bi bi-person-gear"></i>
                <span>Gestión de médicos</span>
            </a>
        </li>

        <li>
            <a href="{{ route('pacientes.ver') }}">
                <i class="bi bi-person-gear"></i>
                <span>Gestión de pacientes</span>
            </a>
        </li>

        <li>
            <a href="{{ route('medicos.eliminados') }}">
                <i class="bi bi-person-x"></i>
                <span>Médicos Desativados</span>
            </a>
        </li>

        <li>
            <a href="{{ route('pacientes.eliminados') }}">
                <i class="bi bi-person-x"></i>
                <span>Pacientes Desativados</span>
            </a>
        </li>

    </ul>
</aside>


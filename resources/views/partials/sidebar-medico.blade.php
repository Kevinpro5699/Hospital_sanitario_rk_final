<aside class="sidebar">
    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('dashboard') }}">
                <i class="bi bi-house-door"></i>
                <span>Inicio</span>
            </a>
        </li>

        <li class="menu-item-with-submenu">
            <a href="#" class="menu-toggle">
                <i class="bi bi-calendar-check"></i>
                <span>Gestión de citas</span>
                <i class="bi bi-chevron-down submenu-icon"></i>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{ route('medico.agenda_hoy') }}">
                        <i class="bi bi-calendar-day"></i>
                        <span>Citas de hoy</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('medico.proximas_citas') }}">
                        <i class="bi bi-calendar2-check"></i>
                        <span>Próximas citas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('medico.ver_citas_medico') }}">
                        <i class="bi bi-list"></i>
                        <span>Todas las citas</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="mt-3 text-uppercase text-white small">
            Pacientes
        </li>

        <li>
            <a href="{{ route('medico.pacientes') }}">
                <i class="bi bi-people"></i>
                <span>Mis pacientes</span>
            </a>
        </li>

    </ul>
</aside>
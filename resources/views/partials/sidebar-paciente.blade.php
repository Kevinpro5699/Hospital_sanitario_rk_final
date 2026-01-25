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
                    <a href="{{ route('paciente.citas.hoy') }}">
                        <i class="bi bi-calendar-day"></i>
                        <span>Citas de hoy</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('paciente.citas.proximas') }}">
                        <i class="bi bi-calendar2-check"></i>
                        <span>Próximas citas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('paciente.citas.todas') }}">
                        <i class="bi bi-list"></i>
                        <span>Todas las citas</span>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="{{ route('paciente.cita.crear') }}">
                <i class="bi bi-calendar"></i>
                <span>Asignar citas</span>
            </a>
        </li>

        <li>
            <a href="{{ route('paciente.recetas') }}">
                <i class="bi bi-capsule"></i>
                <span>Mis recetas</span>
            </a>
        </li>

        <li>
            <a href="{{ route('paciente.historiales') }}">
                <i class="bi bi-journal-medical"></i>
                <span>Historial médico</span>
            </a>
        </li>



    </ul>
</aside>

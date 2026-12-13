<aside class="sidebar">
  <div>
    <div class="brand-logo">
      <div class="logo-badge">R</div>
      <div class="logo-text">
        <span>PARKING</span>
        <small>MASTER</small>
      </div>
    </div>

    <nav class="nav-menu">
      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house fa-fw"></i> Inicio
      </a>
      <a href="{{ route('parking.espacios') }}" class="nav-item {{ request()->routeIs('parking.espacios') ? 'active' : '' }}">
        <i class="fa-solid fa-table-cells-large fa-fw"></i> Gestión de espacios
      </a>
      <a href="{{ route('parking.reservas') }}" class="nav-item {{ request()->routeIs('parking.reservas') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-days fa-fw"></i> Reservas
      </a>
      <a href="{{ route('parking.historial') }}" class="nav-item {{ request()->routeIs('parking.historial') ? 'active' : '' }}">
        <i class="fa-solid fa-clock-rotate-left fa-fw"></i> Historial
      </a>

      @if(Auth::user()->esAdmin())
        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 0.6rem 0;">

        <a href="{{ route('operadores.index') }}" class="nav-item {{ request()->routeIs('operadores.*') ? 'active' : '' }}">
          <i class="fa-solid fa-users fa-fw"></i> Operadores
        </a>
        <a href="{{ route('reportes.index') }}" class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
          <i class="fa-solid fa-chart-column fa-fw"></i> Reportes
        </a>
        <a href="{{ route('parking.configuracion') }}" class="nav-item {{ request()->routeIs('parking.configuracion') ? 'active' : '' }}">
          <i class="fa-solid fa-gear fa-fw"></i> Configuración
        </a>
      @endif
    </nav>
  </div>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="user-avatar">
        {{ strtoupper(substr(Auth::user()->name ?? 'US', 0, 2)) }}
      </div>
      <div class="user-info">
        <strong>{{ Auth::user()->name ?? 'Usuario' }}</strong>
        <small>{{ Auth::user()->esAdmin() ? 'Administrador' : 'Operador' }}</small>
      </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
    <button type="button"
            id="btn-logout"
            class="nav-item"
            style="width: 100%; background: transparent; border: none; text-align: left; cursor: pointer; font: inherit;">
      <i class="fa-solid fa-arrow-right-from-bracket fa-fw"></i> Cerrar Sesión
    </button>
  </div>
</aside>
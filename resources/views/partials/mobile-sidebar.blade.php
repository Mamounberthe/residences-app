<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.residences.*') ? 'active' : '' }}"
           href="{{ route('admin.residences.index') }}">
            <i class="fas fa-hotel me-2"></i> Résidences
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.logements.*') ? 'active' : '' }}"
           href="{{ route('admin.logements.index') }}">
            <i class="fas fa-home me-2"></i> Logements
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.sejours.*') ? 'active' : '' }}"
           href="{{ route('admin.sejours.index') }}">
            <i class="fas fa-calendar-check me-2"></i> Séjours
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}"
           href="{{ route('admin.reservations.index') }}">
            <i class="fas fa-calendar-alt me-2"></i> Réservations
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}"
           href="{{ route('admin.paiements.index') }}">
            <i class="fas fa-credit-card me-2"></i> Paiements
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.depenses.*') ? 'active' : '' }}"
           href="{{ route('admin.depenses.index') }}">
            <i class="fas fa-chart-line me-2"></i> Dépenses
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.incidents.*') ? 'active' : '' }}"
           href="{{ route('admin.incidents.index') }}">
            <i class="fas fa-exclamation-triangle me-2"></i> Incidents
        </a>
    </li>
</ul>

<hr class="my-3">

<div class="mt-3">
    <div class="d-flex align-items-center mb-3">
        <i class="fas fa-user-circle fa-2x me-3"></i>
        <div>
            <h6 class="mb-0">{{ auth()->user()->name }}</h6>
            <small class="text-muted">{{ auth()->user()->role }}</small>
        </div>
    </div>

    <a href="{{ route('profile.edit') }}" class="btn btn-outline-light w-100 mb-2">
        <i class="fas fa-user me-2"></i> Mon profil
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
        </button>
    </form>
</div>

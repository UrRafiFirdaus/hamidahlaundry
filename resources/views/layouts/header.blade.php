<!-- Navbar -->
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <!-- Kiri -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
            </li>
        </ul>

        <!-- Kanan -->
        <ul class="navbar-nav ms-auto">
            <!-- Fullscreen -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Fullscreen">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                </a>
            </li>

            <!-- User menu -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ url(auth()->user()->foto ?? '') }}" class="user-image rounded-circle shadow img-profil"
                        alt="User Image" onerror="this.src='{{ asset('adminlte4/assets/img/avatar.png') }}'">
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        <img src="{{ url(auth()->user()->foto ?? '') }}" class="rounded-circle shadow img-profil"
                            alt="User Image" onerror="this.src='{{ asset('adminlte4/assets/img/avatar.png') }}'">
                        <p>
                            {{ auth()->user()->name }}
                            <small>{{ auth()->user()->email }}</small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('user.profil') }}" class="btn btn-default btn-flat">Profil</a>
                        <a href="#" class="btn btn-default btn-flat float-end"
                            onclick="logout(); return false;">Keluar</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<form action="{{ route('logout') }}" method="post" id="logout-form" style="display: none;">
    @csrf
</form>

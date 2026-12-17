<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                    {{-- Jobsheet 08: foto profil jika ada, jika tidak tampilkan ikon --}}
                    @if (auth()->user()?->foto_url)
                        <img src="{{ auth()->user()->foto_url }}" alt="Foto profil"
                             class="rounded-circle object-fit-cover me-1" width="28" height="28">
                    @else
                        <i class="bi bi-person-circle"></i>
                    @endif
                    {{ auth()->user()?->nama }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text small text-body-secondary">
                            Level: {{ auth()->user()?->getRoleName() }}
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a href="{{ route('profil.index') }}" class="dropdown-item">
                            <i class="bi bi-person-gear"></i> Profil Saya
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('password.change') }}" class="dropdown-item">
                            <i class="bi bi-key"></i> Ganti Password
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
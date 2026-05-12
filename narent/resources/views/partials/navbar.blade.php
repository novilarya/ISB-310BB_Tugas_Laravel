<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">NARENT</a>

        <button class="navbar-toggler white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Armada Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#bantuan">Bantuan</a></li>

                @guest
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm px-3" href="{{ route('register') }}">Daftar</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-login btn-sm px-4" href="{{ route('login') }}">Login</a>
                    </li>
                @else
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            @if(Auth::user()->photo)
                                <img src="{{ Storage::url(Auth::user()->photo) }}" class="rounded-circle" width="30" height="30" style="object-fit:cover;">
                            @else
                                <i class="bi bi-person-circle fs-4"></i>
                            @endif
                            <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="background-color: #76663b;">
                            <li>
                                <span class="dropdown-item-text text-white-50 small">
                                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst(Auth::user()->role) }}
                                </span>
                            </li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item text-white" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item text-white" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-white"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

                <li class="nav-item ms-lg-2">
                    <button id="btn-theme" class="btn nav-link border-0 shadow-none" title="Ganti Tema">
                        <i class="bi bi-moon-stars fs-5" id="theme-icon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

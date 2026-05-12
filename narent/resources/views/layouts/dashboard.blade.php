<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Narent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f0f2f5; }
        .sidebar { width: 250px; min-height: 100vh; background: #1a1a2e; position: fixed; top: 0; left: 0; z-index: 100; transition: all 0.3s; }
        .sidebar .brand { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand span { font-size: 1.4rem; font-weight: 700; color: #c9a84c; letter-spacing: 2px; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 0.75rem 1.5rem; border-radius: 0.5rem; margin: 0.15rem 0.75rem; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(118,102,59,0.4); }
        .sidebar .nav-link i { width: 1.5rem; }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .topbar { background: #fff; padding: 1rem 1.5rem; border-bottom: 1px solid #e0e0e0; display: flex; align-items: center; justify-content: space-between; }
        .page-content { padding: 1.5rem; }
        .stat-card { border-radius: 1rem; border: none; }
        .role-badge-admin { background: #dc3545; color: white; }
        .role-badge-user { background: #0d6efd; color: white; }
        @media (max-width: 768px) {
            .sidebar { width: 0; overflow: hidden; }
            .sidebar.show { width: 250px; }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="brand d-flex align-items-center gap-2">
            <i class="bi bi-bus-front text-warning fs-4"></i>
            <span>NARENT</span>
        </div>
        <nav class="mt-3">
            <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-bus-front"></i> Armada
            </a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('products.create') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('products.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Tambah Armada
            </a>
            @endif
            <a href="{{ route('profile.edit') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Profil Saya
            </a>
            <hr style="border-color:rgba(255,255,255,0.1); margin:0.75rem;">
            <a href="{{ route('home') }}" class="nav-link d-flex align-items-center gap-2">
                <i class="bi bi-house"></i> Ke Beranda
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link d-flex align-items-center gap-2 border-0 w-100 text-start" style="background:none;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="mb-0 fw-bold text-muted">@yield('page-title', 'Dashboard')</h6>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ Auth::user()->isAdmin() ? 'role-badge-admin' : 'role-badge-user' }} px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst(Auth::user()->role) }}
                </span>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark" data-bs-toggle="dropdown">
                        @if(Auth::user()->photo)
                            <img src="{{ Storage::url(Auth::user()->photo) }}" class="rounded-circle" width="36" height="36" style="object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                <i class="bi bi-person-fill text-white"></i>
                            </div>
                        @endif
                        <span class="fw-semibold small d-none d-md-inline">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Narent') - Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; }
        .auth-card { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); border-radius: 1rem; }
        .auth-card .form-control { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #fff; }
        .auth-card .form-control:focus { background: rgba(255,255,255,0.15); border-color: #76663b; box-shadow: 0 0 0 0.2rem rgba(118,102,59,0.25); color: #fff; }
        .auth-card .form-control::placeholder { color: rgba(255,255,255,0.5); }
        .auth-card label { color: rgba(255,255,255,0.8); }
        .brand-logo { font-size: 2rem; font-weight: 700; color: #c9a84c; letter-spacing: 3px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <div class="brand-logo">NARENT</div>
                    <p class="text-white-50 small mt-1">Sistem Manajemen Rental Kendaraan</p>
                </div>
                <div class="auth-card p-4 shadow-lg">
                    @yield('content')
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-white-50 small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

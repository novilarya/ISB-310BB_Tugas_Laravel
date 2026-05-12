@extends('layouts.main')

@section('title', 'Narent - Rental Kendaraan Terpercaya')

@section('content')

    <div class="hero text-center text-white d-flex align-items-center">
        <div class="container">
            <h1>Sistem Manajemen Rental Kendaraan</h1>
            <p>Platform efisien untuk mempermudah operasional bisnis rental Anda, mulai dari manajemen armada hingga pendaftaran pelanggan secara online.</p>
            <div class="mt-4 d-flex gap-3 justify-content-center flex-wrap">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-warning btn-lg px-4 fw-semibold">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-bus-front me-2"></i>Lihat Armada
                    </a>
                @endguest
            </div>
        </div>
    </div>

    <div class="daftar-armada container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Armada Unggulan</h3>
            @auth
            <a href="{{ route('products.index') }}" class="btn btn-outline-warning btn-sm">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
            @endauth
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="{{ asset('assets/jb5-shdt.jpg') }}" class="card-img-top" style="height:200px;object-fit:cover;"/>
                    <div class="card-body">
                        <h5 class="card-title">Grand Priority Class</h5>
                        <p class="card-text">Mulai Dari 6.5 Mio per Hari</p>
                        <span class="stok-text mb-3">2 Unit Ready</span>
                        <div class="mt-2">
                            <a href="{{ route('armada.grand_priority') }}" class="btn btn-primary w-100">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="{{ asset('assets/jb5-mhd.jpg') }}" class="card-img-top" style="height:200px;object-fit:cover;"/>
                    <div class="card-body">
                        <h5 class="card-title">Priority Class</h5>
                        <p class="card-text">Mulai Dari 4.5 Mio per Hari</p>
                        <span class="stok-text mb-3">4 Unit Ready</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="{{ asset('assets/jb5-med.jpg') }}" class="card-img-top" style="height:200px;object-fit:cover;"/>
                    <div class="card-body">
                        <h5 class="card-title">Pioneer Class</h5>
                        <p class="card-text">Mulai Dari 3.25 Mio per Hari</p>
                        <span class="stok-text mb-3">2 Unit Ready</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tentang" class="container mt-5 mb-5 py-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="fw-bold text-white mb-3">Tentang Narent</h3>
                <p class="text-white-50">Narent adalah platform manajemen rental kendaraan terpercaya yang memudahkan pengelolaan armada bus secara efisien dan profesional. Kami menyediakan layanan sewa bus berkualitas untuk berbagai kebutuhan perjalanan.</p>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 text-white">
                            <i class="bi bi-check-circle-fill text-warning fs-5"></i>
                            <span>Armada Berkualitas</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 text-white">
                            <i class="bi bi-check-circle-fill text-warning fs-5"></i>
                            <span>Driver Berpengalaman</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 text-white">
                            <i class="bi bi-check-circle-fill text-warning fs-5"></i>
                            <span>Harga Terjangkau</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 text-white">
                            <i class="bi bi-check-circle-fill text-warning fs-5"></i>
                            <span>Layanan 24/7</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/gpc-interior.jpg') }}" class="img-fluid rounded-3 shadow" alt="Interior Bus">
            </div>
        </div>
    </div>

@endsection

@extends('layouts.main')

@section('title', 'Grand Priority Class - Narent')

@section('content')

    <div class="armada-gpc text-white d-flex align-items-center">
        <div class="container">
            <h1 class="text-right fw-bold">Grand Priority Class</h1>
            <p>Kelas dengan konfigurasi seat 2-2 dimana penumpang mendapatkan layanan berupa <br>
               AC, Toilet, Recleaning Seat, Selimut, Bantal, Guling, Snack, Wifi, Layanan Makan Khusus, <br>
               USB Plug, Android Entertainment System, dan Layanan Pramugara/i.</p>
        </div>
    </div>

    <div class="gpc-interior text-center text-white d-flex align-items-center">
        <div class="container">
            <h1 class="text-right fw-bold">Konfigurasi Seat 2-2</h1>
            <p>Konfigurasi seat 2-2 menawarkan ruang yang lebih luas dan kenyamanan optimal bagi setiap penumpang. Cocok untuk perjalanan jarak jauh menggunakan bus pariwisata NA Jaya Utama, dengan ruang gerak yang memadai demi menunjang kenyamanan sepanjang perjalanan.</p>
        </div>
    </div>

    <div class="container py-5 text-center">
        <a href="{{ route('home') }}" class="btn btn-outline-warning me-2">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
        @auth
        <a href="{{ route('products.index') }}" class="btn btn-warning">
            <i class="bi bi-bus-front me-2"></i>Lihat Semua Armada
        </a>
        @endauth
    </div>

@endsection

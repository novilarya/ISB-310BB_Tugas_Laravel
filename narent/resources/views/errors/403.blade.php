@extends('layouts.main')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="container py-5 text-center text-white">
    <i class="bi bi-shield-x" style="font-size:5rem; color:#c9a84c;"></i>
    <h1 class="mt-3 fw-bold">403</h1>
    <h4>Akses Ditolak</h4>
    <p class="text-white-50">Anda tidak memiliki izin untuk mengakses halaman ini. Hanya Admin yang dapat melakukan tindakan ini.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-warning mt-3">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>
@endsection

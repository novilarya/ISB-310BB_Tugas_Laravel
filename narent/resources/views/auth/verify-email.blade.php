@extends('layouts.auth')

@section('title', 'Verifikasi Email')

@section('content')
    <h4 class="text-white fw-bold text-center mb-1">Verifikasi Email</h4>
    <p class="text-white-50 text-center small mb-4">
        Terima kasih sudah mendaftar! Silakan verifikasi email Anda dengan mengklik
        tautan yang telah kami kirimkan.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success py-2 small">
            <i class="bi bi-check-circle me-2"></i>
            Tautan verifikasi baru telah dikirimkan ke alamat email Anda.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            <i class="bi bi-envelope me-2"></i>Kirim Ulang Email Verifikasi
        </button>
    </form>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary w-100 text-white-50 small">
            <i class="bi bi-box-arrow-right me-2"></i>Keluar dari Akun
        </button>
    </form>
@endsection

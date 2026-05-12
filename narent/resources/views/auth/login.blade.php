@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h4 class="text-white fw-bold text-center mb-1">Selamat Datang</h4>
    <p class="text-white-50 text-center small mb-4">Masuk ke akun Narent Anda</p>

    @if(session('success'))
        <div class="alert alert-success py-2 small"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="••••••••" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label text-white-50 small" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="text-white-50 small mb-0">Belum punya akun?
            <a href="{{ route('register') }}" class="text-warning fw-semibold">Daftar sekarang</a>
        </p>
    </div>
@endsection

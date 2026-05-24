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

    <div class="d-flex align-items-center my-3">
        <hr class="flex-grow-1" style="border-color: rgba(255,255,255,0.15);">
        <span class="mx-3 text-white-50 small">atau</span>
        <hr class="flex-grow-1" style="border-color: rgba(255,255,255,0.15);">
    </div>

    <a href="{{ route('google.redirect') }}"
        class="btn w-100 fw-semibold text-white d-flex align-items-center justify-content-center gap-2 no-underline"
        style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.25); backdrop-filter: blur(4px); transition: background 0.2s;"
        onmouseover="this.style.background='rgba(255,255,255,0.18)'"
        onmouseout="this.style.background='rgba(255,255,255,0.1)'">
        <svg width="18" height="18" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            <path fill="none" d="M0 0h48v48H0z"/>
        </svg>
        Masuk dengan Google
    </a>
@endsection

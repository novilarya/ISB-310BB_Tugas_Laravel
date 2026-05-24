@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <h4 class="text-white fw-bold text-center mb-1">Buat Akun Baru</h4>
    <p class="text-white-50 text-center small mb-4">Bergabung dengan Narent</p>

    @if(session('error'))
        <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('register.proses') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small">Nama Lengkap</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com" value="{{ old('email') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="Min. 6 karakter" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label small">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                placeholder="Ulangi password" required>
        </div>

        <div class="mb-3">
            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
            @error('g-recaptcha-response')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
        </button>
    </form>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <div class="text-center mt-4">
        <p class="text-white-50 small mb-0">Sudah punya akun?
            <a href="{{ route('login') }}" class="text-warning fw-semibold">Masuk di sini</a>
        </p>
    </div>
@endsection

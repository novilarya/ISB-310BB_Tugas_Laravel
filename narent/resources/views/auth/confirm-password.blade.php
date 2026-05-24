@extends('layouts.auth')

@section('title', 'Konfirmasi Password')

@section('content')
    <h4 class="text-white fw-bold text-center mb-1">Konfirmasi Password</h4>
    <p class="text-white-50 text-center small mb-4">
        Ini adalah area aman. Konfirmasi password Anda sebelum melanjutkan.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label class="form-label small">Password</label>
            <input type="password" name="password" id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password Anda" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            <i class="bi bi-lock-fill me-2"></i>Konfirmasi
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}" class="text-white-50 small">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>
@endsection

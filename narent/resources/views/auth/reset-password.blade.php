@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <h4 class="text-white fw-bold text-center mb-1">Reset Password</h4>
    <p class="text-white-50 text-center small mb-4">Masukkan password baru untuk akun Anda.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label small">Email</label>
            <input type="email" name="email" id="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com"
                value="{{ old('email', $request->email) }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small">Password Baru</label>
            <input type="password" name="password" id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Min. 6 karakter" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label small">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                class="form-control"
                placeholder="Ulangi password baru" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            <i class="bi bi-shield-check me-2"></i>Reset Password
        </button>
    </form>
@endsection

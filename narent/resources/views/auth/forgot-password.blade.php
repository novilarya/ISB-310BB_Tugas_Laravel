@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <h4 class="text-white fw-bold text-center mb-1">Lupa Password?</h4>
    <p class="text-white-50 text-center small mb-4">
        Masukkan email Anda, kami akan mengirimkan tautan untuk mereset password.
    </p>

    @if (session('status'))
        <div class="alert alert-success py-2 small">
            <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger py-2 small">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label small">Email</label>
            <input type="email" name="email" id="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            <i class="bi bi-envelope me-2"></i>Kirim Tautan Reset Password
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="text-white-50 small mb-0">Ingat password?
            <a href="{{ route('login') }}" class="text-warning fw-semibold">Masuk di sini</a>
        </p>
    </div>
@endsection

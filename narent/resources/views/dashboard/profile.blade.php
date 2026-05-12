@extends('layouts.dashboard')

@section('title', 'Edit Profil')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 fw-bold py-3">
                <i class="bi bi-person-circle me-2 text-warning"></i>Edit Profil
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li class="small">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Profile Photo --}}
                    <div class="text-center mb-4">
                        @if($user->photo)
                            <img src="{{ Storage::url($user->photo) }}" class="rounded-circle mb-2" id="photo-preview" width="120" height="120" style="object-fit:cover;border:3px solid #76663b;">
                        @else
                            <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center mx-auto mb-2" id="photo-default" style="width:120px;height:120px;">
                                <i class="bi bi-person-fill fs-1 text-white"></i>
                            </div>
                            <img src="" class="rounded-circle mb-2 d-none" id="photo-preview" width="120" height="120" style="object-fit:cover;border:3px solid #76663b;">
                        @endif
                        <div>
                            <label for="photo" class="btn btn-sm btn-outline-secondary mt-2">
                                <i class="bi bi-camera me-1"></i>Ganti Foto
                            </label>
                            <input type="file" name="photo" id="photo" class="d-none" accept="image/*" onchange="previewPhoto(this)">
                        </div>
                        <p class="text-muted small mt-1">JPG, PNG, WEBP. Maks 2MB</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                            <small class="text-muted">Role tidak dapat diubah sendiri</small>
                        </div>

                        <div class="col-12"><hr></div>
                        <div class="col-12">
                            <h6 class="fw-bold text-muted">Ganti Password <span class="fw-normal small">(Opsional)</span></h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">
                            <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('photo-preview');
            var def = document.getElementById('photo-default');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (def) def.classList.add('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

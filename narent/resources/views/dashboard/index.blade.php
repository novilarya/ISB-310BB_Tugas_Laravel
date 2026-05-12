@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm h-100" style="background: linear-gradient(135deg,#1a1a2e,#16213e);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:rgba(201,168,76,0.2);">
                    <i class="bi bi-bus-front fs-3 text-warning"></i>
                </div>
                <div>
                    <p class="mb-0 text-white-50 small">Total Armada</p>
                    <h3 class="mb-0 fw-bold">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm h-100" style="background: linear-gradient(135deg,#0f3460,#16213e);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:rgba(13,110,253,0.2);">
                    <i class="bi bi-shield-check fs-3 text-info"></i>
                </div>
                <div>
                    <p class="mb-0 text-white-50 small">Role Anda</p>
                    <h5 class="mb-0 fw-bold">{{ ucfirst(Auth::user()->role) }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm h-100" style="background: linear-gradient(135deg,#76663b,#4a3f25);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:rgba(255,255,255,0.15);">
                    <i class="bi bi-person-check fs-3 text-white"></i>
                </div>
                <div>
                    <p class="mb-0 text-white-50 small">Status</p>
                    <h5 class="mb-0 fw-bold">Aktif</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-4">
                @if(Auth::user()->photo)
                    <img src="{{ Storage::url(Auth::user()->photo) }}" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover;border:3px solid #76663b;">
                @else
                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center mx-auto mb-3" style="width:100px;height:100px;">
                        <i class="bi bi-person-fill fs-1 text-white"></i>
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ Auth::user()->name }}</h5>
                <p class="text-muted small mb-2">{{ Auth::user()->email }}</p>
                <span class="badge {{ Auth::user()->isAdmin() ? 'bg-danger' : 'bg-primary' }} px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst(Auth::user()->role) }}
                </span>
                <div class="mt-3">
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil me-1"></i>Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 fw-bold">
                <i class="bi bi-info-circle me-2 text-warning"></i>Informasi Akses
            </div>
            <div class="card-body">
                @if(Auth::user()->isAdmin())
                <div class="alert alert-warning border-0">
                    <i class="bi bi-shield-fill-check me-2"></i><strong>Anda adalah Admin</strong>
                    <p class="mb-0 mt-1 small">Anda memiliki akses penuh untuk mengelola data armada (CRUD), melihat semua data, dan mengelola sistem.</p>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i>Tambah armada baru</li>
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i>Edit data armada</li>
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i>Hapus data armada</li>
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i>Upload gambar armada</li>
                </ul>
                @else
                <div class="alert alert-info border-0">
                    <i class="bi bi-person-check me-2"></i><strong>Anda adalah User</strong>
                    <p class="mb-0 mt-1 small">Anda dapat melihat daftar armada yang tersedia dan mengelola profil Anda.</p>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i>Lihat daftar armada</li>
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i>Lihat detail armada</li>
                    <li class="list-group-item d-flex align-items-center gap-2"><i class="bi bi-x-circle-fill text-danger"></i>Tambah / edit / hapus armada (Admin only)</li>
                </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

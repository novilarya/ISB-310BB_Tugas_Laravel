@extends('layouts.dashboard')

@section('title', 'Manajemen Armada')
@section('page-title', 'Manajemen Armada')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Daftar Armada</h5>
        <p class="text-muted small mb-0">{{ $products->count() }} armada terdaftar</p>
    </div>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('products.create') }}" class="btn btn-warning fw-semibold">
        <i class="bi bi-plus-circle me-2"></i>Tambah Armada
    </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#1a1a2e; color:white;">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="py-3">Gambar</th>
                        <th class="py-3">Nama Armada</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Brand</th>
                        <th class="py-3">Harga/Hari</th>
                        <th class="py-3">Stok</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $item)
                    <tr>
                        <td class="px-4">{{ $i + 1 }}</td>
                        <td>
                            @if($item->product_image)
                                <img src="{{ Storage::url($item->product_image) }}" class="rounded" width="60" height="45" style="object-fit:cover;">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center bg-light" style="width:60px;height:45px;">
                                    <i class="bi bi-bus-front text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->product_name }}</td>
                        <td><span class="badge bg-secondary">{{ $item->category->category_name ?? '-' }}</span></td>
                        <td><span class="badge bg-primary">{{ $item->brand->brand_name ?? '-' }}</span></td>
                        <td class="text-danger fw-semibold">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $item->product_stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $item->product_stock }} unit
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('products.show', $item->product_id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(Auth::user()->isAdmin())
                            <a href="{{ route('products.edit', $item->product_id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $item->product_id) }}" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus armada ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data armada
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

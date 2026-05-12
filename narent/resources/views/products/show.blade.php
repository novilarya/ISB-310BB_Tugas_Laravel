@extends('layouts.dashboard')

@section('title', $product->product_name)
@section('page-title', 'Detail Armada')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                @if($product->product_image)
                    <img src="{{ Storage::url($product->product_image) }}" class="w-100 rounded-top" style="max-height:300px;object-fit:cover;">
                @else
                    <div class="w-100 d-flex align-items-center justify-content-center rounded-top" style="height:200px;background:#f0f2f5;">
                        <i class="bi bi-bus-front text-muted" style="font-size:4rem;"></i>
                    </div>
                @endif
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h4 class="fw-bold mb-0">{{ $product->product_name }}</h4>
                        <span class="badge {{ $product->product_stock > 0 ? 'bg-success' : 'bg-danger' }} fs-6 px-3">
                            {{ $product->product_stock > 0 ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:#f8f9fa;">
                                <p class="text-muted small mb-1">Kategori</p>
                                <span class="badge bg-secondary fs-6">{{ $product->category->category_name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:#f8f9fa;">
                                <p class="text-muted small mb-1">Brand</p>
                                <span class="badge bg-primary fs-6">{{ $product->brand->brand_name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:#f8f9fa;">
                                <p class="text-muted small mb-1">Harga per Hari</p>
                                <h5 class="fw-bold text-danger mb-0">Rp {{ number_format($product->product_price, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:#f8f9fa;">
                                <p class="text-muted small mb-1">Stok Unit</p>
                                <h5 class="fw-bold mb-0">{{ $product->product_stock }} unit</h5>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('products.edit', $product->product_id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('products.destroy', $product->product_id) }}" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus armada ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Hapus</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Tambah Armada')
@section('page-title', 'Tambah Armada Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 fw-bold py-3">
                <i class="bi bi-plus-circle me-2 text-warning"></i>Form Tambah Armada
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)<li class="small">{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-bus-front me-1"></i>Nama Armada</label>
                        <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror"
                            placeholder="Masukkan nama armada" value="{{ old('product_name') }}" required>
                        @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-grid me-1"></i>Kategori</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="" disabled selected>Pilih kategori...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->category_id }}" {{ old('category_id') == $cat->category_id ? 'selected' : '' }}>
                                        {{ $cat->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-tag me-1"></i>Brand</label>
                            <select name="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                                <option value="" disabled selected>Pilih brand...</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->brand_id }}" {{ old('brand_id') == $brand->brand_id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-currency-dollar me-1"></i>Harga per Hari</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="product_price" class="form-control @error('product_price') is-invalid @enderror"
                                    placeholder="0" value="{{ old('product_price') }}" min="0" required>
                                @error('product_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-box-seam me-1"></i>Stok Unit</label>
                            <input type="number" name="product_stock" class="form-control @error('product_stock') is-invalid @enderror"
                                placeholder="0" value="{{ old('product_stock') }}" min="0" required>
                            @error('product_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold"><i class="bi bi-image me-1"></i>Gambar Armada</label>
                        <input type="file" name="product_image" id="product_image" class="form-control @error('product_image') is-invalid @enderror"
                            accept="image/*" onchange="previewImage(this)">
                        <small class="text-muted">JPG, PNG, WEBP. Maks 2MB. (Opsional)</small>
                        @error('product_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="mt-2 d-none" id="image-preview-wrap">
                            <img id="image-preview" src="" class="rounded" style="max-height:180px;max-width:100%;object-fit:cover;">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">
                            <i class="bi bi-check-circle me-2"></i>Simpan Armada
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview-wrap').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush


@extends('layouts.app')

@section('title', 'Tambah Produk - KasirKu')
@section('page-title', 'Tambah Produk')
@section('page-subtitle', 'Tambahkan produk baru ke dalam toko')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name"
                        class="form-control" value="{{ old('name') }}"
                        required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>
                    <input type="file"
                        name="image"
                        class="form-control"
                        accept="image/*">

                    <small class="text-muted">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku"
                        class="form-control" value="{{ old('sku') }}"
                        required>
                    @error('sku')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Barcode (Opsional)</label>
                    <input type="text" name="barcode"
                        class="form-control" value="{{ old('barcode') }}">
                    @error('barcode')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="purchase_price"
                        class="form-control" min="0" step="0.01"
                        value="{{ old('purchase_price') }}" required>
                    @error('purchase_price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="selling_price"
                        class="form-control" min="0" step="0.01"
                        value="{{ old('selling_price') }}" required>
                    @error('selling_price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stock"
                        class="form-control" min="0"
                        value="{{ old('stock', 0) }}" required>
                    @error('stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="minimum_stock"
                        class="form-control" min="0"
                        value="{{ old('minimum_stock', 5) }}" required>
                    @error('minimum_stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="unit"
                        class="form-control"
                        value="{{ old('unit', 'pcs') }}" required>
                    @error('unit')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1"
                            class="form-check-input" id="is_active"
                            @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">
                            Produk Aktif
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    Simpan Produk
                </button>
                <a href="{{ route('products.index') }}"
                    class="btn-custom btn-custom-light">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

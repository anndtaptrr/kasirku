
@extends('layouts.app')

@section('title', 'Edit Produk - KasirKu')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui informasi produk')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>

                    @if ($product->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                width="120"
                                class="rounded-3">
                        </div>
                    @endif

                    <input type="file"
                        name="image"
                        class="form-control"
                        accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                    </small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>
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
                    <input type="text" name="sku" class="form-control"
                        value="{{ old('sku', $product->sku) }}" required>
                    @error('sku')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Barcode (Opsional)</label>
                    <input type="text" name="barcode" class="form-control"
                        value="{{ old('barcode', $product->barcode) }}">
                    @error('barcode')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="purchase_price"
                        class="form-control" min="0" step="0.01"
                        value="{{ old('purchase_price', $product->purchase_price) }}" required>
                    @error('purchase_price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="selling_price"
                        class="form-control" min="0" step="0.01"
                        value="{{ old('selling_price', $product->selling_price) }}" required>
                    @error('selling_price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control"
                        min="0" value="{{ old('stock', $product->stock) }}" required>
                    @error('stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="minimum_stock" class="form-control"
                        min="0" value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
                    @error('minimum_stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="unit" class="form-control"
                        value="{{ old('unit', $product->unit) }}" required>
                    @error('unit')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1"
                            class="form-check-input" id="is_active"
                            @checked(old('is_active', $product->is_active))>
                        <label class="form-check-label" for="is_active">
                            Produk Aktif
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    Simpan Perubahan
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


@extends('layouts.app')

@section('title', 'Detail Produk - KasirKu')
@section('page-title', 'Detail Produk')
@section('page-subtitle', 'Informasi lengkap produk')

@section('content')

{{-- Header Produk --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="rounded-3"
                        style="width: 85px; height: 85px; object-fit: cover;">
                @else
                    <div class="rounded-3 p-3"
                        style="background: #e9f5ed;">
                        <i class="bi bi-box-seam fs-2"
                            style="color: #0b3b2e;"></i>
                    </div>
                @endif

                <div>
                    <h4 class="fw-bold mb-1">{{ $product->name }}</h4>
                    <span class="text-muted">
                        {{ $product->category->name }} · {{ $product->sku }}
                    </span>
                </div>
            </div>

            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
    </div>
</div>

{{-- Informasi Harga --}}
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="text-muted mb-2">
                    <i class="bi bi-wallet2 me-2"></i>Harga Beli
                </div>
                <h3 class="fw-bold mb-0">
                    Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="text-muted mb-2">
                    <i class="bi bi-cash-stack me-2"></i>Harga Jual
                </div>
                <h3 class="fw-bold mb-0" style="color: #16834b;">
                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>
</div>

{{-- Informasi Stok --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Informasi Stok</h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="p-3 rounded-3"
                    style="background: #e9f5ed;">
                    <small class="text-muted">Stok Saat Ini</small>
                    <h2 class="fw-bold mb-0" style="color: #0b3b2e;">
                        {{ $product->stock }}
                        <small class="fs-6">{{ $product->unit }}</small>
                    </h2>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="p-3 rounded-3"
                    style="background: #f5f5f5;">
                    <small class="text-muted">Stok Minimum</small>
                    <h2 class="fw-bold mb-0">
                        {{ $product->minimum_stock }}
                        <small class="fs-6">{{ $product->unit }}</small>
                    </h2>
                </div>
            </div>
        </div>

        @if ($product->stock <= $product->minimum_stock)
            <div class="alert alert-warning mb-0 mt-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Stok produk sudah mencapai batas minimum.
            </div>
        @else
            <div class="text-success mt-2">
                <i class="bi bi-check-circle me-2"></i>
                Stok produk masih mencukupi.
            </div>
        @endif
    </div>
</div>

{{-- Informasi Tambahan --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Informasi Produk</h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <small class="text-muted">Nama Produk</small>
                <p class="fw-semibold mb-0">{{ $product->name }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Kategori</small>
                <p class="fw-semibold mb-0">{{ $product->category->name }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">SKU</small>
                <p class="fw-semibold mb-0">{{ $product->sku }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Barcode</small>
                <p class="fw-semibold mb-0">{{ $product->barcode ?? '-' }}</p>
            </div>

            <div class="col-12">
                <small class="text-muted">Deskripsi</small>
                <p class="mb-0">
                    {{ $product->description ?: 'Tidak ada deskripsi.' }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Tombol Aksi --}}
<div class="d-flex gap-2 mb-4">
    <a href="{{ route('products.edit', $product->id) }}"
        class="btn-custom btn-custom-primary">
        <i class="bi bi-pencil me-1"></i>
        Edit Produk
    </a>

    <a href="{{ route('products.index') }}"
        class="btn-custom btn-custom-light">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
</div>

@endsection

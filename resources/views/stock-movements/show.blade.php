
@extends('layouts.app')

@section('title', 'Detail Perubahan Stok - KasirKu')
@section('page-title', 'Detail Perubahan Stok')
@section('page-subtitle', 'Informasi lengkap perubahan stok produk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Informasi Perubahan Stok</h5>

        <a href="{{ route('stock-movements.index') }}"
            class="btn-custom btn-custom-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-body p-4">

        {{-- NAMA PRODUK --}}
        <div class="mb-4">
            <h4 class="fw-bold mb-2">
                {{ $stockMovement->product->name }}
            </h4>

            @if ($stockMovement->type === 'in')
                <span class="badge bg-success">Stok Masuk</span>
            @elseif ($stockMovement->type === 'out')
                <span class="badge bg-danger">Stok Keluar</span>
            @else
                <span class="badge bg-warning text-dark">Penyesuaian</span>
            @endif

            @if ($stockMovement->type === 'in')
                @if ($stockMovement->is_paid)
                    <span class="badge bg-success">Sudah Dibayar</span>
                @else
                    <span class="badge bg-warning text-dark">Belum Dibayar</span>
                @endif
            @endif
        </div>

        <hr>

        {{-- INFORMASI STOK --}}
        <h6 class="fw-bold mb-3">Informasi Stok</h6>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <small class="text-muted d-block mb-1">Jumlah Perubahan</small>
                <h5 class="fw-bold">
                    {{ $stockMovement->quantity }}
                    {{ $stockMovement->product->unit }}
                </h5>
            </div>

            <div class="col-md-4">
                <small class="text-muted d-block mb-1">Stok Sebelum</small>
                <h5 class="fw-bold">{{ $stockMovement->stock_before }}</h5>
            </div>

            <div class="col-md-4">
                <small class="text-muted d-block mb-1">Stok Sesudah</small>
                <h5 class="fw-bold">{{ $stockMovement->stock_after }}</h5>
            </div>
        </div>

        <hr>

        {{-- INFORMASI LAINNYA --}}
        <h6 class="fw-bold mb-3">Informasi Lainnya</h6>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Supplier</small>
                <span>{{ $stockMovement->supplier?->name ?? '-' }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Dicatat Oleh</small>
                <span>{{ $stockMovement->user?->name ?? 'Belum ada' }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Tanggal</small>
                <span>{{ $stockMovement->created_at->timezone('Asia/Jakarta')->format('d F Y, H:i') }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Catatan</small>
                <span>{{ $stockMovement->notes ?? '-' }}</span>
            </div>
        </div>

    </div>
</div>
@endsection

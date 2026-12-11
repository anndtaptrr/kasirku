
@extends('layouts.app')

@section('title', 'Detail Supplier - KasirKu')
@section('page-title', 'Detail Supplier')
@section('page-subtitle', 'Informasi lengkap pemasok barang')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1">{{ $supplier->name }}</h5>
            <span class="text-muted">
                {{ $supplier->company_name ?? 'Supplier perorangan' }}
            </span>
        </div>

        @if ($supplier->is_active)
            <span class="badge bg-success">Aktif</span>
        @else
            <span class="badge bg-secondary">Nonaktif</span>
        @endif
    </div>

    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-3 rounded bg-light h-100">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-telephone fs-3 text-success"></i>
                        <div>
                            <small class="text-muted">Nomor Telepon</small>
                            <h6 class="mb-0">{{ $supplier->phone ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 rounded bg-light h-100">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-envelope fs-3 text-success"></i>
                        <div>
                            <small class="text-muted">Email</small>
                            <h6 class="mb-0">{{ $supplier->email ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <hr>
                <h6 class="mb-3">
                    <i class="bi bi-geo-alt text-success"></i>
                    Alamat Supplier
                </h6>
                <p class="mb-0">
                    {{ $supplier->address ?? 'Alamat belum tersedia.' }}
                </p>
            </div>

            <div class="col-12">
                <hr>
                <h6 class="mb-3">
                    <i class="bi bi-box-seam text-success"></i>
                    Ringkasan Riwayat Stok
                </h6>
                <h4>{{ $supplier->stockMovements->count() }}</h4>
                <small class="text-muted">Total pencatatan perubahan stok dari supplier ini</small>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('suppliers.index') }}"
                class="btn-custom btn-custom-light">
                Kembali
            </a>

            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                class="btn-custom btn-custom-primary">
                <i class="bi bi-pencil"></i> Edit Supplier
            </a>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('title', 'Detail Pengeluaran - KasirKu')
@section('page-title', 'Detail Pengeluaran')
@section('page-subtitle', 'Informasi lengkap pengeluaran toko')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Detail Pengeluaran</h5>
            <small class="text-muted">{{ $expense->expense_number }}</small>
        </div>

        <span class="badge bg-danger-subtle text-danger px-3 py-2">
            Pengeluaran
        </span>
    </div>

    <div class="card-body p-4">

        <div class="rounded-3 p-4 mb-4" style="background: #fff5f5;">
            <small class="text-muted">Total Pengeluaran</small>
            <h3 class="fw-bold text-danger mb-0">
                Rp {{ number_format($expense->amount, 0, ',', '.') }}
            </h3>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Nomor Pengeluaran</small>
                <span class="fw-semibold">{{ $expense->expense_number }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Kategori</small>
                <span class="fw-semibold">{{ $expense->category }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Keterangan</small>
                <span class="fw-semibold">{{ $expense->description }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Tanggal Pengeluaran</small>
                <span class="fw-semibold">
                    {{ $expense->expense_date->format('d/m/Y') }}
                </span>
            </div>

            <div class="col-md-12">
                <small class="text-muted d-block mb-1">Catatan Tambahan</small>
                <span class="fw-semibold">
                    {{ $expense->notes ?: '-' }}
                </span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Dibuat Pada</small>
                <span class="fw-semibold">
                    {{ $expense->created_at->format('d/m/Y H:i') }}
                </span>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Terakhir Diperbarui</small>
                <span class="fw-semibold">
                    {{ $expense->updated_at->format('d/m/Y H:i') }}
                </span>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('expenses.index') }}"
                class="btn-custom btn-custom-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection

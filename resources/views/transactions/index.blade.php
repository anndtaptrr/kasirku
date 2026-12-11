
@extends('layouts.app')

@section('title', 'Transaksi - KasirKu')
@section('page-title', 'Transaksi')
@section('page-subtitle', 'Kelola dan pantau transaksi penjualan')

@section('content')

<div class="card border-0 shadow-sm">

    {{-- HEADER --}}
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center p-4 transaction-header">
        <div>
            <h5 class="fw-bold mb-1">Riwayat Transaksi</h5>
            <small class="text-muted">Daftar seluruh transaksi penjualan</small>
        </div>

        <div class="d-flex gap-2 transaction-actions">
            <a href="{{ route('transactions.export', request()->query()) }}"
                class="btn-custom btn-custom-secondary">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Export Excel
            </a>

            <a href="{{ route('transactions.export-pdf', request()->query()) }}"
                class="btn-custom btn-custom-secondary">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>

            <a href="{{ route('transactions.create') }}"
                class="btn-custom btn-custom-primary">
                <i class="bi bi-cart-plus"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <div class="card-body p-4">

        {{-- FILTER TRANSAKSI --}}
        <form action="{{ route('transactions.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Cari Invoice</label>
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Masukkan nomor invoice..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Pembayaran</label>
                        <select name="payment_method" class="form-select">
                            <option value="">Semua</option>
                            <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ request('end_date') }}">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-search me-1"></i> Terapkan Filter
                        </button>

                        <a href="{{ route('transactions.index') }}" class="btn-custom btn-custom-light">
                            Reset
                        </a>
                    </div>

                </div>
            </div>
        </form>

        {{-- RINGKASAN PENJUALAN --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Total Transaksi</small>
                                <h3 class="fw-bold mt-2 mb-0">
                                    {{ number_format($totalTransactions, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="rounded-3 p-3"
                                style="background:#e9f5ed;color:#0b3b2e;">
                                <i class="bi bi-receipt fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Total Penjualan</small>
                                <h4 class="fw-bold mt-2 mb-0">
                                    Rp {{ number_format($totalSales, 0, ',', '.') }}
                                </h4>
                            </div>
                            <div class="rounded-3 p-3"
                                style="background:#e9f5ed;color:#0b3b2e;">
                                <i class="bi bi-cash-stack fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Total Diskon</small>
                                <h4 class="fw-bold mt-2 mb-0">
                                    Rp {{ number_format($totalDiscount, 0, ',', '.') }}
                                </h4>
                            </div>
                            <div class="rounded-3 p-3"
                                style="background:#fff4e5;color:#b7791f;">
                                <i class="bi bi-tag fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- DAFTAR TRANSAKSI --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Transaksi</h5>
                <small class="text-muted">
                    Menampilkan {{ $transactions->count() }} transaksi pada halaman ini
                </small>
            </div>
        </div>

        @forelse ($transactions as $transaction)

            <a href="{{ route('transactions.show', $transaction->id) }}"
                class="text-decoration-none text-dark">

                <div class="d-flex align-items-center gap-3 py-3 px-2 border-bottom transaction-item">

                    {{-- IKON --}}
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:48px;height:48px;background:#e9f5ed;color:#0b3b2e;">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>

                    {{-- INFORMASI --}}
                    <div class="flex-grow-1 transaction-info">
                        <div class="fw-semibold">
                            {{ $transaction->invoice_number }}
                        </div>

                        <small class="text-muted">
                            {{ $transaction->created_at->format('d M Y, H:i') }}
                            · {{ strtoupper($transaction->payment_method) }}
                        </small>

                        <div class="mt-1">
                            @if ($transaction->status === 'completed')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    {{-- NOMINAL --}}
                    <div class="text-end transaction-amount">
                        <small class="text-muted d-block">Total Pembayaran</small>
                        <div class="fw-bold text-success">
                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                        </div>
                    </div>

                    <i class="bi bi-chevron-right text-muted transaction-chevron"></i>

                </div>

            </a>

        @empty

            <div class="text-center text-muted py-5">
                <i class="bi bi-receipt fs-1"></i>
                <p class="mt-2 mb-0">Belum ada transaksi.</p>
            </div>

        @endforelse

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>

    </div>
</div>

@endsection

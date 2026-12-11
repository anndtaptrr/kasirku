
@extends('layouts.app')

@section('title', 'Pengeluaran - KasirKu')
@section('page-title', 'Pengeluaran')
@section('page-subtitle', 'Kelola dan pantau pengeluaran toko')

@section('content')

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pengeluaran</p>
                        <h4 class="fw-bold mb-0">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </h4>
                    </div>
                    <div class="rounded-3 p-3"
                        style="background:#e9f5ed;color:#0b3b2e;">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Jumlah Pengeluaran</p>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($totalExpenses, 0, ',', '.') }} transaksi
                        </h4>
                    </div>
                    <div class="rounded-3 p-3"
                        style="background:#e9f5ed;color:#0b3b2e;">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- DAFTAR PENGELUARAN --}}
<div class="card border-0 shadow-sm">

    {{-- HEADER --}}
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center p-4 expenses-header">
        <div>
            <h5 class="fw-bold mb-1">Riwayat Pengeluaran</h5>
            <small class="text-muted">Daftar seluruh pengeluaran toko</small>
        </div>

        <a href="{{ route('expenses.create') }}"
            class="btn-custom btn-custom-primary expenses-add-button">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Pengeluaran
        </a>
    </div>

    <div class="card-body p-4">

        {{-- FILTER --}}
        <form action="{{ route('expenses.index') }}" method="GET"
            class="card border-0 shadow-sm mb-4 expenses-filter">

            <div class="card-body">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Cari Pengeluaran</label>
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Nomor atau keterangan..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}"
                                    {{ request('category') === $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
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

                    <div class="col-12 d-flex gap-2 expenses-filter-actions">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-search me-1"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('expenses.index') }}"
                            class="btn-custom btn-custom-light">
                            Reset
                        </a>
                    </div>

                </div>
            </div>
        </form>

        {{-- LIST PENGELUARAN --}}
        @forelse ($expenses as $expense)

            <div class="d-flex align-items-center justify-content-between gap-3 py-3 px-2 border-bottom expenses-item">
                <div class="d-flex align-items-center gap-3 flex-grow-1 expenses-info">

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:#e9f5ed;color:#0b3b2e;">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>

                    <div class="expenses-description">
                        <div class="fw-semibold">
                            {{ $expense->description }}
                        </div>

                        <small class="text-muted">
                            {{ $expense->expense_number }}
                            <span class="mx-1">•</span>
                            {{ $expense->category }}
                            <span class="mx-1">•</span>
                            {{ $expense->expense_date->format('d M Y') }}
                        </small>
                    </div>

                </div>

                <div class="text-end expenses-amount">
                    <div class="fw-bold text-danger">
                        - Rp {{ number_format($expense->amount, 0, ',', '.') }}
                    </div>

                    <div class="d-flex gap-2 justify-content-end mt-2">

                        <a href="{{ route('expenses.show', $expense->id) }}"
                            class="btn btn-sm btn-light">
                            <i class="bi bi-eye"></i>
                        </a>

                        @if (!$expense->stockMovement()->exists())
                            <a href="{{ route('expenses.edit', $expense->id) }}"
                                class="btn btn-sm btn-light">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('expenses.destroy', $expense->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif

                    </div>
                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-wallet2 text-muted" style="font-size:48px;"></i>
                <h6 class="fw-semibold mt-3">Belum Ada Pengeluaran</h6>
                <p class="text-muted mb-0">
                    Pengeluaran toko yang ditambahkan akan muncul di sini.
                </p>
            </div>

        @endforelse

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $expenses->links() }}
        </div>

    </div>
</div>

@endsection

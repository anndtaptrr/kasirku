
@extends('layouts.app')

@section('title', 'Riwayat Stok - KasirKu')
@section('page-title', 'Riwayat Stok')
@section('page-subtitle', 'Pantau semua perubahan stok produk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center stock-header">
        <h5 class="mb-0">Daftar Pergerakan Stok</h5>

        <div class="d-flex gap-2 stock-header-actions">
            <a href="{{ route('stock-movements.unpaid') }}"
                class="btn-custom btn-custom-secondary">
                <i class="bi bi-receipt"></i> Tagihan Belum Dibayar
            </a>

            <a href="{{ route('stock-movements.create') }}"
                class="btn-custom btn-custom-primary">
                <i class="bi bi-plus-lg"></i> Catat Perubahan Stok
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="mt-3">

            @forelse ($stockMovements as $movement)

                <div class="py-3 border-bottom">

                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">

                        {{-- INFORMASI PRODUK --}}
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">
                                {{ $movement->product->name }}
                            </h6>

                            <small class="text-muted">
                                {{ $movement->created_at->format('d/m/Y H:i') }}
                                <span class="mx-1">•</span>
                                {{ $movement->supplier?->name ?? 'Tanpa supplier' }}
                            </small>

                            <div class="mt-2">
                                @if ($movement->type === 'in')
                                    <span class="badge bg-success">Stok Masuk</span>
                                @elseif ($movement->type === 'out')
                                    <span class="badge bg-danger">Stok Keluar</span>
                                @else
                                    <span class="badge bg-warning text-dark">Penyesuaian</span>
                                @endif

                                @if ($movement->type === 'in')
                                    @if ($movement->is_paid)
                                        <span class="badge bg-success">Sudah Dibayar</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                    @endif
                                @endif
                            </div>
                        </div>

                        {{-- JUMLAH --}}
                        <div>
                            <small class="text-muted d-block">Jumlah Perubahan</small>
                            <span class="fw-semibold">
                                {{ $movement->quantity }} {{ $movement->product->unit }}
                            </span>
                        </div>

                        {{-- STOK --}}
                        <div>
                            <small class="text-muted d-block">Stok Awal → Akhir</small>
                            <span class="fw-semibold">
                                {{ $movement->stock_before }}
                                <i class="bi bi-arrow-right mx-1"></i>
                                {{ $movement->stock_after }}
                            </span>
                        </div>

                        {{-- AKSI --}}
                        <div class="d-flex align-items-center gap-2">

                            <a href="{{ route('stock-movements.show', $movement->id) }}"
                                class="btn-custom btn-custom-light btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            @if ($movement->type === 'in' && !$movement->is_paid)
                                <form action="{{ route('stock-movements.pay', $movement->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Tandai stok ini sebagai sudah dibayar?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="btn-custom btn-custom-primary btn-sm">
                                        <i class="bi bi-check-circle"></i> Lunasi
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>
                </div>

            @empty

                <div class="text-center text-muted py-5">
                    <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                    Belum ada riwayat perubahan stok.
                </div>

            @endforelse

        </div>

        <div class="mt-3">
            {{ $stockMovements->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

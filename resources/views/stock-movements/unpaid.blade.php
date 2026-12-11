@extends('layouts.app')

@section('title', 'Tagihan Stok - KasirKu')
@section('page-title', 'Tagihan Stok Belum Dibayar')
@section('page-subtitle', 'Daftar pembelian stok yang masih memiliki tagihan')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="card border-0 bg-light mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Tagihan Belum Dibayar</small>

                        <h4 class="fw-bold text-danger mt-2 mb-0">
                            Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                        </h4>
                    </div>

                    <a href="{{ route('stock-movements.index') }}"
                        class="btn-custom btn-custom-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Riwayat Stok
                    </a>
                </div>
            </div>
        </div>
        <div class="mt-4">

            @forelse ($stockMovements as $movement)

                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 py-3 border-bottom">

                    {{-- INFORMASI PRODUK --}}
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">
                            {{ $movement->product->name }}
                        </h6>

                        <small class="text-muted">
                            {{ $movement->supplier->name ?? 'Tanpa supplier' }}
                            <span class="mx-1">•</span>
                            {{ $movement->created_at->format('d/m/Y') }}
                        </small>
                    </div>

                    {{-- DETAIL TAGIHAN --}}
                    <div>
                        <small class="text-muted d-block">Jumlah</small>
                        <span class="fw-semibold">
                            {{ $movement->quantity }} {{ $movement->product->unit }}
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block">Harga Beli</small>
                        <span>
                            Rp {{ number_format($movement->purchase_price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block">Total Tagihan</small>
                        <span class="fw-bold text-danger">
                            Rp {{ number_format($movement->quantity * $movement->purchase_price, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- TOMBOL BAYAR --}}
                    <div>
                        <form action="{{ route('stock-movements.pay', $movement) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menandai tagihan ini sudah dibayar?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-custom btn-custom-primary btn-sm">
                                Bayar Sekarang
                            </button>
                        </form>
                    </div>

                </div>

            @empty

                <div class="text-center text-muted py-5">
                    <i class="bi bi-check-circle fs-2 d-block mb-2"></i>
                    Tidak ada tagihan stok yang belum dibayar.
                </div>

            @endforelse

        </div>

        <div class="mt-3">
            {{ $stockMovements->links() }}
        </div>

    </div>
</div>

@endsection
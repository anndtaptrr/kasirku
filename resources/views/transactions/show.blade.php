
@extends('layouts.app')

@section('title', 'Detail Transaksi - KasirKu')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', 'Informasi lengkap transaksi penjualan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('transactions.index') }}"
        class="btn-custom btn-custom-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <button onclick="window.print()"
        class="btn-custom btn-custom-primary">
        <i class="bi bi-printer"></i> Cetak Struk
    </button>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="card border-0 shadow-sm" id="invoice">
            <div class="card-body p-4 p-md-5">

                {{-- HEADER --}}
                <div class="text-center mb-4">
                    <div class="mb-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                            style="width:55px;height:55px;background:#e9f5e9;color:#198754;">
                            <i class="bi bi-shop fs-3"></i>
                        </span>
                    </div>

                    <h2 class="fw-bold mb-1">KasirKu</h2>

                    <p class="text-muted mb-2">
                        Sistem Informasi Penjualan
                    </p>

                    <span class="badge rounded-pill px-3 py-2"
                        style="background:#e6f4ea;color:#198754;">
                        <i class="bi bi-check-circle-fill"></i>
                        TRANSAKSI LUNAS
                    </span>
                </div>

                <div style="border-top:2px dashed #198754;"></div>

                {{-- INFORMASI INVOICE --}}
                <div class="rounded-3 p-3 my-4"
                    style="background:#f7faf7;">

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <small class="text-muted">Nomor Invoice</small>
                            <div class="fw-bold">
                                {{ $transaction->invoice_number }}
                            </div>
                        </div>

                        <div class="col-sm-6 text-sm-end">
                            <small class="text-muted">Tanggal Transaksi</small>
                            <div class="fw-bold">
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted">Kasir</small>
                            <div class="fw-semibold">
                                {{ $transaction->user?->name ?? 'Kasir' }}
                            </div>
                        </div>

                        <div class="col-sm-6 text-sm-end">
                            <small class="text-muted">Pembayaran</small>
                            <div class="fw-semibold">
                                {{ strtoupper($transaction->payment_method) }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PRODUK --}}
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-bag-check text-success"></i>
                    Rincian Pembelian
                </h6>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr style="background:#edf6ed;">
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Diskon</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($transaction->details as $detail)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $detail->product->name }}
                                    </td>

                                    <td class="text-center">
                                        {{ $detail->quantity }}
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($detail->selling_price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end text-danger">
                                        Rp {{ number_format($detail->discount, 0, ',', '.') }}
                                    </td>

                                    <td class="text-end fw-semibold">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                
                {{-- RINGKASAN --}}
                <div class="row mt-4">
                    <div class="col-12">

                        <div class="rounded-3 px-2 py-4"
                            style="background:#f7faf7;">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold mb-0">
                                    <i class="bi bi-receipt text-success me-2"></i>
                                    Ringkasan Pembayaran
                                </h6>

                                <span class="badge rounded-pill px-3 py-2"
                                    style="background:#e6f4ea;color:#198754;">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    LUNAS
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <strong>
                                    Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Diskon Produk</span>
                                <strong class="text-danger">
                                    Rp {{ number_format($transaction->details->sum('discount'), 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Diskon Transaksi</span>
                                <strong class="text-danger">
                                    Rp {{ number_format(
                                        $transaction->discount - $transaction->details->sum('discount'),
                                        0, ',', '.'
                                    ) }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Pajak</span>
                                <strong>
                                    Rp {{ number_format($transaction->tax, 0, ',', '.') }}
                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center py-2">
                                <strong class="fs-5">Total Pembayaran</strong>
                                <h4 class="fw-bold text-success mb-0">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </h4>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Jumlah Dibayar</span>
                                <strong>
                                    Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Kembalian</span>
                                <strong class="text-success">
                                    Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>
                    </div>
                </div>


                {{-- CATATAN --}}
                @if ($transaction->notes)
                    <div class="mt-4">
                        <small class="text-muted fw-bold">CATATAN</small>
                        <p class="mb-0">{{ $transaction->notes }}</p>
                    </div>
                @endif

                {{-- FOOTER --}}
                <div class="text-center mt-5">
                    <div style="border-top:2px dashed #198754;"></div>

                    <div class="mt-4">
                        <i class="bi bi-heart-fill text-success fs-5"></i>

                        <h5 class="fw-bold mt-2">
                            Terima Kasih!
                        </h5>

                        <p class="text-muted mb-1">
                            Terima kasih telah berbelanja.
                        </p>

                        <small class="text-muted">
                            Kepuasan pelanggan adalah prioritas kami.
                        </small>

                        <div class="mt-3">
                            <small class="fw-semibold text-success">
                                KASIRKU • SIMPLE, FAST, RELIABLE
                            </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<style>
    @media print {
        @page {
            margin: 12mm;
        }

        body * {
            visibility: hidden;
        }

        #invoice,
        #invoice * {
            visibility: visible;
        }

        #invoice {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
        }

        #invoice .card-body {
            padding: 15px !important;
        }

        .table {
            font-size: 12px;
        }
    }
</style>
@endpush

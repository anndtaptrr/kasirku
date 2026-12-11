
@extends('layouts.app')

@section('title', 'Laporan Penjualan - KasirKu')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Analisis dan pantau performa penjualan toko')

@section('content')


{{-- HEADER LAPORAN --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center p-4 sales-report-header">

        {{-- JUDUL --}}
        <div>
            <h5 class="fw-bold mb-1">Laporan Penjualan</h5>
            <small class="text-muted">Ringkasan dan analisis penjualan toko</small>
        </div>

        {{-- TOMBOL EXPORT --}}
        <div class="d-flex gap-2 sales-report-actions">
            <a href="{{ route('reports.sales.export-excel', request()->query()) }}"
                class="btn-custom btn-custom-secondary">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Export Excel
            </a>

            <a href="{{ route('reports.sales.export-pdf', request()->query()) }}"
                class="btn-custom btn-custom-primary">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>
        </div>

    </div>

    <div class="card-body p-4">

        {{-- FILTER TANGGAL --}}
        <form action="{{ route('reports.sales') }}" method="GET"
            class="card border-0 shadow-sm sales-report-filter">
            <div class="card-body">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ $startDate }}">
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ $endDate }}">
                    </div>

                    <div class="col-12 d-flex gap-2 sales-report-filter-actions">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>

                        <a href="{{ route('reports.sales') }}"
                            class="btn-custom btn-custom-light">
                            Reset
                        </a>
                    </div>

                </div>
            </div>
        </form>

    </div>
</div>


{{-- RINGKASAN --}}
<div class="row g-3">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-muted small mb-2">
                    Total Penjualan
                </div>
                <h4 class="fw-bold mb-0">
                    Rp {{ number_format($totalSales, 0, ',', '.') }}
                </h4>
                <small class="text-muted">Omzet periode ini</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-muted small mb-2">
                    Total Transaksi
                </div>
                <h4 class="fw-bold mb-0">
                    {{ number_format($totalTransactions) }}
                </h4>
                <small class="text-muted">Transaksi selesai</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-muted small mb-2">
                    Total Diskon
                </div>
                <h4 class="fw-bold mb-0">
                    Rp {{ number_format($totalDiscount, 0, ',', '.') }}
                </h4>
                <small class="text-muted">Diskon transaksi</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-muted small mb-2">
                    Rata-rata Transaksi
                </div>
                <h4 class="fw-bold mb-0">
                    Rp {{ number_format($averageSales, 0, ',', '.') }}
                </h4>
                <small class="text-muted">Nilai per transaksi</small>
            </div>
        </div>
    </div>

</div>

{{-- GRAFIK PENJUALAN --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">Grafik Penjualan</h5>
        <small class="text-muted">
            Perkembangan omzet berdasarkan tanggal
        </small>
    </div>

    <div class="card-body px-4 pb-4">
        <div id="salesReportChart" style="height: 350px;"></div>
    </div>
</div>


{{-- PRODUK TERLARIS --}}
<div class="card border-0 shadow-sm mt-4">

    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">Produk Terlaris</h5>
        <small class="text-muted">
            5 produk dengan jumlah penjualan terbanyak
        </small>
    </div>

    <div class="card-body px-4 pt-0">

        @forelse ($bestSellingProducts as $product)

            <div class="d-flex align-items-center gap-3 py-3 px-2 border-bottom">

                {{-- NOMOR --}}
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:48px;height:48px;background:#e9f5ed;color:#0b3b2e;">
                    <span class="fw-bold fs-5">
                        {{ $loop->iteration }}
                    </span>
                </div>

                {{-- INFORMASI PRODUK --}}
                <div class="flex-grow-1">
                    <div class="fw-semibold">
                        {{ $product->product->name ?? 'Produk dihapus' }}
                    </div>

                    <small class="text-muted">
                        {{ number_format($product->total_quantity, 0, ',', '.') }} produk terjual
                    </small>
                </div>

                {{-- NOMINAL --}}
                <div class="text-end">
                    <small class="text-muted d-block">Total Penjualan</small>
                    <div class="fw-bold text-success">
                        Rp {{ number_format($product->total_sales, 0, ',', '.') }}
                    </div>
                </div>

            </div>

        @empty

            <div class="text-center text-muted py-5">
                <i class="bi bi-box-seam fs-1"></i>
                <p class="mt-2 mb-0">Belum ada data penjualan.</p>
            </div>

        @endforelse

    </div>
</div>

{{-- METODE PEMBAYARAN --}}
<div class="card border-0 shadow-sm mt-4">

    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">Metode Pembayaran</h5>
        <small class="text-muted">
            Ringkasan transaksi berdasarkan metode pembayaran
        </small>
    </div>

    <div class="card-body px-4 pt-0">

        @php
            $paymentIcons = [
                'cash' => 'bi-cash-stack',
                'transfer' => 'bi-bank',
                'qris' => 'bi-qr-code',
            ];
        @endphp

        @forelse ($paymentMethods as $payment)

            <div class="d-flex align-items-center gap-3 py-3 px-2 border-bottom">

                {{-- IKON --}}
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:48px;height:48px;background:#e9f5ed;color:#0b3b2e;">
                    <i class="bi {{ $paymentIcons[$payment->payment_method] ?? 'bi-wallet2' }} fs-4"></i>
                </div>

                {{-- INFORMASI --}}
                <div class="flex-grow-1">
                    <div class="fw-semibold">
                        {{ strtoupper($payment->payment_method) }}
                    </div>

                    <small class="text-muted">
                        {{ number_format($payment->total_transactions, 0, ',', '.') }} transaksi
                    </small>
                </div>

                {{-- NOMINAL --}}
                <div class="text-end">
                    <small class="text-muted d-block">Total Pembayaran</small>
                    <div class="fw-bold text-success">
                        Rp {{ number_format($payment->total_sales, 0, ',', '.') }}
                    </div>
                </div>

            </div>

        @empty

            <div class="text-center text-muted py-5">
                <i class="bi bi-wallet2 fs-1"></i>
                <p class="mt-2 mb-0">Belum ada data pembayaran.</p>
            </div>

        @endforelse

    </div>
</div>



@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labels = @json($chartLabels);
        const data = @json($chartData);

        const options = {
            series: [{
                name: 'Penjualan',
                data: data
            }],

            chart: {
                type: 'area',
                height: 350,
                toolbar: {
                    show: false
                }
            },

            colors: ['#234b3c'],

            dataLabels: {
                enabled: false
            },

            stroke: {
                curve: 'smooth',
                width: 3
            },

            xaxis: {
                categories: labels
            },

            yaxis: {
                labels: {
                    formatter: function (value) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            },

            tooltip: {
                y: {
                    formatter: function (value) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            },

            fill: {
                type: 'gradient',
                gradient: {
                    opacityFrom: 0.35,
                    opacityTo: 0.05
                }
            }
        };

        const chart = new ApexCharts(
            document.querySelector('#salesReportChart'),
            options
        );

        chart.render();
    });
</script>
@endpush

@endsection

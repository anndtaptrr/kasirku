
@extends('layouts.app')

@section('title', 'Dashboard - KasirKu')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan dan aktivitas toko hari ini')

@section('content')

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Penjualan Hari Ini</small>
                        <h4 class="fw-bold mt-2 mb-0">
                            Rp {{ number_format($totalSalesToday, 0, ',', '.') }}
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

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Transaksi Hari Ini</small>
                        <h3 class="fw-bold mt-2 mb-0">
                            {{ $transactionCountToday }}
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

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Produk</small>
                        <h3 class="fw-bold mt-2 mb-0">
                            {{ $totalProducts }}
                        </h3>
                    </div>
                    <div class="rounded-3 p-3"
                        style="background:#e9f5ed;color:#0b3b2e;">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Stok Menipis</small>
                        <h3 class="fw-bold mt-2 mb-0">
                            {{ $lowStockProducts }}
                        </h3>
                    </div>
                    <div class="rounded-3 p-3"
                        style="background:#fff4e5;color:#b7791f;">
                        <i class="bi bi-exclamation-triangle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
{{-- RINGKASAN KEUANGAN --}}
<div class="row g-3 mb-4">

    {{-- PEMASUKAN --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Pemasukan Hari Ini</small>
                <h5 class="fw-bold text-success mt-2 mb-0">
                    Rp {{ number_format($totalIncomeToday, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    {{-- PENGELUARAN --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Pengeluaran Hari Ini</small>
                <h5 class="fw-bold text-danger mt-2 mb-0">
                    Rp {{ number_format($totalExpenseToday, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    {{-- KEUNTUNGAN SEMENTARA --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Estimasi Keuangan Hari Ini</small>
                <h5 class="fw-bold mt-2 mb-0">
                    Rp {{ number_format($profitToday, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    {{-- TAGIHAN STOK --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Tagihan Stok Belum Dibayar</small>
                <h5 class="fw-bold text-warning mt-2 mb-0">
                    Rp {{ number_format($unpaidStockBills, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

</div>

{{-- GRAFIK PENJUALAN --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 pt-4 px-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="mb-1">Grafik Penjualan</h5>
                <p class="text-muted mb-0 small">
                    Ringkasan penjualan berdasarkan periode
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('dashboard', ['period' => '7days']) }}"
                    class="btn-custom {{ $period === '7days' ? 'btn-custom-primary' : 'btn-custom-light' }}">
                    7 Hari
                </a>

                <a href="{{ route('dashboard', ['period' => '30days']) }}"
                    class="btn-custom {{ $period === '30days' ? 'btn-custom-primary' : 'btn-custom-light' }}">
                    30 Hari
                </a>

                <a href="{{ route('dashboard', ['period' => 'month']) }}"
                    class="btn-custom {{ $period === 'month' ? 'btn-custom-primary' : 'btn-custom-light' }}">
                    Bulan Ini
                </a>
            </div>
        </div>
    </div>

    <div class="card-body px-4">
        <div id="salesChart"></div>
    </div>
</div>

{{-- NOTIFIKASI STOK HABIS --}}
@if ($outOfStockProducts > 0)
    <div class="alert alert-warning border-0 mb-3">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Terdapat <strong>{{ $outOfStockProducts }}</strong>
        produk yang stoknya habis.
    </div>
@endif

{{-- DAFTAR STOK MENIPIS --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Notifikasi Stok</h5>
                <small class="text-muted">
                    Produk yang perlu segera diperhatikan
                </small>
            </div>

            <a href="{{ route('products.low-stock') }}"
                class="btn-custom btn-custom-light btn-sm">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @forelse ($lowStockItems as $product)

            <div class="d-flex align-items-center gap-3 py-3 border-bottom">

                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:44px;height:44px;background:#fff4e5;color:#b7791f;">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>

                <div class="flex-grow-1">
                    <div class="fw-semibold">
                        {{ $product->name }}
                    </div>

                    <small class="text-muted">
                        Stok minimum: {{ $product->minimum_stock }}
                        {{ $product->unit }}
                    </small>
                </div>

                <div class="text-end">
                    @if ($product->stock == 0)
                        <span class="badge bg-danger">Habis</span>
                    @else
                        <span class="badge bg-warning text-dark">Menipis</span>
                    @endif

                    <div class="small fw-semibold mt-1">
                        {{ $product->stock }} {{ $product->unit }}
                    </div>
                </div>

            </div>

        @empty

            <div class="text-center text-muted py-4">
                <i class="bi bi-check-circle fs-1 text-success"></i>
                <p class="mt-2 mb-0">
                    Semua stok produk masih aman.
                </p>
            </div>

        @endforelse

    </div>
</div>

{{-- TRANSAKSI TERBARU --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Transaksi Terbaru</h5>
                <small class="text-muted">
                    Aktivitas penjualan terbaru di toko
                </small>
            </div>

            <a href="{{ route('transactions.index') }}"
                class="btn-custom btn-custom-light btn-sm">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @forelse ($recentTransactions as $transaction)

            <a href="{{ route('transactions.show', $transaction->id) }}"
                class="text-decoration-none text-dark">

                <div class="d-flex align-items-center gap-3 py-3 border-bottom dashboard-transaction-item">

                    {{-- IKON --}}
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:48px;height:48px;background:#e9f5ed;color:#0b3b2e;">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>

                    {{-- INFORMASI TRANSAKSI --}}
                    <div class="flex-grow-1 dashboard-transaction-info">
                        <div class="fw-semibold">
                            {{ $transaction->invoice_number }}
                        </div>

                        <small class="text-muted">
                            {{ $transaction->created_at->format('d M Y, H:i') }}
                            · {{ strtoupper($transaction->payment_method) }}
                        </small>
                    </div>

                    {{-- TOTAL DAN STATUS --}}
                    <div class="text-end dashboard-transaction-amount">
                        <div class="fw-bold text-success">
                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                        </div>

                        <small class="text-success">
                            <i class="bi bi-check-circle-fill"></i>
                            {{ ucfirst($transaction->status) }}
                        </small>
                    </div>

                    <i class="bi bi-chevron-right text-muted dashboard-transaction-chevron"></i>

                </div>

            </a>

        @empty

            <div class="text-center text-muted py-5">
                <i class="bi bi-receipt fs-1"></i>
                <p class="mt-2 mb-0">Belum ada transaksi.</p>
            </div>

        @endforelse

    </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const options = {
        chart: {
            type: 'area',
            height: 300,
            toolbar: {
                show: false
            }
        },

        series: [{
            name: 'Penjualan',
            data: @json($salesChartData)
        }],

        xaxis: {
            categories: @json($salesChartLabels)
        },

        colors: ['#0b3b2e'],

        stroke: {
            curve: 'smooth',
            width: 3
        },

        dataLabels: {
            enabled: false
        },

        fill: {
            type: 'gradient',
            gradient: {
                opacityFrom: 0.35,
                opacityTo: 0.05
            }
        },

        yaxis: {
            labels: {
                formatter: function (value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', {
                        notation: 'compact'
                    }).format(value);
                }
            }
        },

        tooltip: {
            y: {
                formatter: function (value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                }
            }
        }
    };

    const chart = new ApexCharts(
        document.querySelector('#salesChart'),
        options
    );

    chart.render();
});
</script>
@endpush
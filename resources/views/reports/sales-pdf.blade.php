
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #0b3b2e;
            margin-bottom: 5px;
        }

        .period {
            text-align: center;
            margin-bottom: 25px;
        }

        h4 {
            color: #0b3b2e;
            margin-top: 22px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e9f5ed;
            color: #0b3b2e;
        }

        .summary td:first-child {
            width: 35%;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>LAPORAN PENJUALAN KASIRKU</h2>

    <div class="period">
        Periode {{ $startDate }} sampai {{ $endDate }}
    </div>

    <h4>Ringkasan Penjualan</h4>

    <table class="summary">
        <tr>
            <td>Total Penjualan</td>
            <td>Rp {{ number_format($totalSales, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Transaksi</td>
            <td>{{ number_format($totalTransactions, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Diskon</td>
            <td>Rp {{ number_format($totalDiscount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Rata-rata Penjualan</td>
            <td>Rp {{ number_format($averageSales, 0, ',', '.') }}</td>
        </tr>
    </table>

    <h4>Produk Terlaris</h4>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th>Jumlah Terjual</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bestSellingProducts as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->product->name ?? 'Produk dihapus' }}</td>
                    <td>{{ $product->total_quantity }}</td>
                    <td>Rp {{ number_format($product->total_sales, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data penjualan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h4>Metode Pembayaran</h4>

    <table>
        <thead>
            <tr>
                <th>Metode Pembayaran</th>
                <th>Jumlah Transaksi</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($paymentMethods as $payment)
                <tr>
                    <td>{{ strtoupper($payment->payment_method) }}</td>
                    <td>{{ $payment->total_transactions }}</td>
                    <td>Rp {{ number_format($payment->total_sales, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi KasirKu</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
            color: #234b3c;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            padding: 10px;
            background: #f1f5f2;
            border: 1px solid #ddd;
            text-align: center;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions th {
            background: #234b3c;
            color: white;
            padding: 9px 6px;
        }

        .transactions td {
            border: 1px solid #ddd;
            padding: 8px 6px;
        }

        .transactions tr:nth-child(even) {
            background: #f8faf9;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            color: #777;
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN TRANSAKSI</h2>
        <strong>KASIRKU</strong>
        <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Transaksi</strong><br>
                {{ $totalTransactions }}
            </td>
            <td>
                <strong>Total Penjualan</strong><br>
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </td>
            <td>
                <strong>Total Diskon</strong><br>
                Rp {{ number_format($totalDiscount, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="transactions">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Invoice</th>
                <th>Tanggal</th>
                <th>Pembayaran</th>
                <th>Subtotal</th>
                <th>Diskon</th>
                <th>Total</th>
                <th>Dibayar</th>
                <th>Kembalian</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $transaction->invoice_number }}</td>
                    <td>{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ strtoupper($transaction->payment_method) }}</td>
                    <td class="text-right">
                        {{ number_format($transaction->subtotal, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($transaction->discount, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($transaction->total, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($transaction->change_amount, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        {{ $transaction->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">
                        Tidak ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan dibuat secara otomatis oleh sistem KasirKu.
    </div>

</body>
</html>

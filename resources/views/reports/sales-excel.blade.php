
<table>
    <tr>
        <th colspan="2">LAPORAN PENJUALAN KASIRKU</th>
    </tr>
    <tr>
        <td>Periode</td>
        <td>{{ $startDate }} s/d {{ $endDate }}</td>
    </tr>
</table>

<br>

<table>
    <tr>
        <th colspan="2">RINGKASAN PENJUALAN</th>
    </tr>
    <tr>
        <th>Keterangan</th>
        <th>Jumlah</th>
    </tr>
    <tr>
        <td>Total Penjualan</td>
        <td>{{ $totalSales }}</td>
    </tr>
    <tr>
        <td>Total Transaksi</td>
        <td>{{ $totalTransactions }}</td>
    </tr>
    <tr>
        <td>Total Diskon</td>
        <td>{{ $totalDiscount }}</td>
    </tr>
    <tr>
        <td>Rata-rata Penjualan</td>
        <td>{{ $averageSales }}</td>
    </tr>
</table>

<br>

<table>
    <tr>
        <th colspan="3">PRODUK TERLARIS</th>
    </tr>
    <tr>
        <th>Nama Produk</th>
        <th>Jumlah Terjual</th>
        <th>Total Penjualan</th>
    </tr>
    @foreach ($bestSellingProducts as $product)
        <tr>
            <td>{{ $product->product->name ?? 'Produk dihapus' }}</td>
            <td>{{ $product->total_quantity }}</td>
            <td>{{ $product->total_sales }}</td>
        </tr>
    @endforeach
</table>

<br>

<table>
    <tr>
        <th colspan="3">METODE PEMBAYARAN</th>
    </tr>
    <tr>
        <th>Metode</th>
        <th>Jumlah Transaksi</th>
        <th>Total Penjualan</th>
    </tr>
    @foreach ($paymentMethods as $payment)
        <tr>
            <td>{{ strtoupper($payment->payment_method) }}</td>
            <td>{{ $payment->total_transactions }}</td>
            <td>{{ $payment->total_sales }}</td>
        </tr>
    @endforeach
</table>

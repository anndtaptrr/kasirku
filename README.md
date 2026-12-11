# KasirKu

Aplikasi kasir berbasis web untuk membantu pengelolaan transaksi penjualan, stok barang, dan laporan keuangan toko.

## Tentang Proyek

KasirKu merupakan aplikasi Point of Sale (POS) yang dikembangkan menggunakan Laravel. Aplikasi ini dirancang untuk mempermudah pengelolaan operasional toko melalui satu sistem yang terintegrasi.

## Fitur Utama

### Dashboard
- Ringkasan penjualan dan transaksi.
- Informasi stok produk.
- Grafik penjualan.
- Ringkasan pemasukan dan pengeluaran.

### Manajemen Data
- Pengelolaan kategori produk.
- Pengelolaan produk.
- Pengelolaan supplier.
- Upload gambar produk.

### Manajemen Stok
- Pencatatan stok masuk.
- Pencatatan stok keluar.
- Penyesuaian stok.
- Riwayat pergerakan stok.
- Pengelolaan pembayaran pembelian stok.

### Transaksi Kasir
- Pencatatan transaksi penjualan.
- Pembayaran tunai dan non-tunai.
- Perhitungan kembalian.
- Cetak struk transaksi.
- Riwayat transaksi.

### Laporan
- Laporan penjualan berdasarkan periode.
- Grafik penjualan.
- Produk terlaris.
- Ringkasan metode pembayaran.
- Export laporan ke Excel dan PDF.

### Pengeluaran
- Pencatatan pengeluaran toko.
- Riwayat pengeluaran.
- Ringkasan pemasukan dan pengeluaran.

## Teknologi

- PHP 8.3
- Laravel 13
- MySQL
- Blade
- Bootstrap 5
- JavaScript
- ApexCharts
- HTML dan CSS

## Persyaratan Instalasi

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau versi yang sesuai.
- Composer.
- Node.js dan NPM.
- MySQL.

## Cara Instalasi

1. Clone repository:

   ```bash
   git clone URL_REPOSITORY
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd kasirku
   ```

3. Install dependency PHP:

   ```bash
   composer install
   ```

4. Install dependency JavaScript:

   ```bash
   npm install
   ```

5. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Pada Windows, bisa menggunakan:

   ```bash
   copy .env.example .env
   ```

6. Generate application key:

   ```bash
   php artisan key:generate
   ```

7. Buat database MySQL, kemudian sesuaikan konfigurasi database pada file `.env`.

8. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

9. Build asset:

   ```bash
   npm run build
   ```

10. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

11. Buka aplikasi melalui:

    ```text
    http://127.0.0.1:8000
    ```

## Catatan

KasirKu saat ini dikembangkan sebagai proyek pembelajaran dan portofolio pengembangan aplikasi web.

---

**KasirKu** — Aplikasi Kasir Berbasis Web.
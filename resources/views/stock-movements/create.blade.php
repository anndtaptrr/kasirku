
@extends('layouts.app')

@section('title', 'Catat Perubahan Stok - KasirKu')
@section('page-title', 'Catat Perubahan Stok')
@section('page-subtitle', 'Tambah stok, kurangi stok, atau sesuaikan stok fisik')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">Form Perubahan Stok</h5>
        <small class="text-muted">Catat perubahan persediaan produk.</small>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('stock-movements.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- PRODUK --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Produk</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">Pilih Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- JENIS PERUBAHAN --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jenis Perubahan</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="">Pilih Jenis</option>
                        <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
                        <option value="adjustment" {{ old('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian Stok</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- JUMLAH --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jumlah</label>
                    <input type="number" name="quantity"
                        class="form-control"
                        value="{{ old('quantity') }}" min="0" required>
                    <small class="text-muted">
                        Untuk penyesuaian, masukkan jumlah stok fisik sebenarnya.
                    </small>
                    @error('quantity')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- SUPPLIER --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Supplier (Opsional)</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">Tidak ada supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DETAIL PEMBELIAN --}}
                <div class="col-12" id="purchase-section" style="display: none;">
                    <div class="rounded-3 p-4 mt-2" style="background: #f7faf8;">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-receipt me-2"></i>
                            Detail Pembelian
                        </h6>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga Beli per Unit</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                        name="purchase_price"
                                        id="purchase_price"
                                        class="form-control"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('purchase_price') }}"
                                        placeholder="Contoh: 3000">
                                </div>
                                @error('purchase_price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Total Pembelian</label>
                                <div class="form-control bg-light fw-bold" id="total-purchase">
                                    Rp 0
                                </div>
                                <small class="text-muted">
                                    Jumlah × harga beli per unit.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status Pembayaran</label>
                                <select name="is_paid" id="is_paid" class="form-select">
                                    <option value="">Pilih Status</option>
                                    <option value="1" {{ old('is_paid') == '1' ? 'selected' : '' }}>
                                        Sudah Dibayar
                                    </option>
                                    <option value="0" {{ old('is_paid') === '0' ? 'selected' : '' }}>
                                        Belum Dibayar
                                    </option>
                                </select>
                                @error('is_paid')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="alert alert-info mb-0 small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Jika sudah dibayar, pengeluaran akan dicatat otomatis.
                                    Jika belum dibayar, pengeluaran belum dicatat.
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- CATATAN --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan</label>
                    <textarea name="notes" class="form-control" rows="3"
                        placeholder="Contoh: Pembelian barang dari supplier">{{ old('notes') }}</textarea>
                    @error('notes')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('stock-movements.index') }}"
                    class="btn-custom btn-custom-light">Batal</a>

                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const typeSelect = document.getElementById('type');
    const purchaseSection = document.getElementById('purchase-section');
    const purchasePrice = document.getElementById('purchase_price');
    const isPaid = document.getElementById('is_paid');
    const quantityInput = document.querySelector('[name="quantity"]');
    const totalPurchase = document.getElementById('total-purchase');

    function updatePurchaseSection() {
        const isStockIn = typeSelect.value === 'in';

        purchaseSection.style.display = isStockIn ? 'block' : 'none';

        purchasePrice.required = isStockIn;
        isPaid.required = isStockIn;

        purchasePrice.disabled = !isStockIn;
        isPaid.disabled = !isStockIn;

        calculateTotal();
    }

    function calculateTotal() {
        const quantity = Number(quantityInput.value) || 0;
        const price = Number(purchasePrice.value) || 0;
        const total = quantity * price;

        totalPurchase.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    typeSelect.addEventListener('change', updatePurchaseSection);
    quantityInput.addEventListener('input', calculateTotal);
    purchasePrice.addEventListener('input', calculateTotal);

    updatePurchaseSection();
</script>
@endpush


@extends('layouts.app')

@section('title', 'Kasir - KasirKu')
@section('page-title', 'Kasir')
@section('page-subtitle', 'Buat transaksi penjualan baru')

@section('content')
<div class="row g-4">

    {{-- DAFTAR PRODUK --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Pilih Produk</h5>
            </div>

            <div class="card-body">

                {{-- SEARCH PRODUK --}}
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                            id="product-search"
                            class="form-control"
                            placeholder="Cari nama produk atau SKU...">
                    </div>
                </div>

                <div class="row g-3" id="product-list">
                    @forelse ($products as $product)
                        <div class="col-md-6 col-xl-4 product-item"
                            data-search="{{ strtolower($product->name . ' ' . $product->sku) }}">

                            <div class="card h-100 border">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="card-img-top"
                                        style="height: 130px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="height: 130px; background: #f0f4f0;">
                                        <i class="bi bi-image fs-1 text-muted"></i>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h6>{{ $product->name }}</h6>

                                    <small class="text-muted">
                                        SKU: {{ $product->sku }}
                                    </small>

                                    <h6 class="text-success mt-3">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </h6>

                                    <small class="text-muted">
                                        Stok: {{ $product->stock }} {{ $product->unit }}
                                    </small>

                                    <button type="button"
                                        class="btn-custom btn-custom-primary btn-sm w-100 mt-auto add-product"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-price="{{ $product->selling_price }}"
                                        data-stock="{{ $product->stock }}">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-4">
                            Belum ada produk yang tersedia.
                        </div>
                    @endforelse
                </div>

                <div id="no-search-result"
                    class="text-center text-muted py-4"
                    style="display: none;">
                    Produk tidak ditemukan.
                </div>
            </div>
        </div>
    </div>

    {{-- KERANJANG --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-cart3"></i> Keranjang Belanja
                </h5>
            </div>

            <div class="card-body">
                <form action="{{ route('transactions.store') }}"
                    method="POST" id="transaction-form">
                    @csrf

                    <div id="cart-items">
                        <p class="text-center text-muted py-4">
                            Keranjang masih kosong.
                        </p>
                    </div>

                    <div id="cart-inputs"></div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong id="subtotal">Rp 0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon Produk</span>
                        <strong id="item-discount-total" class="text-danger">
                            Rp 0
                        </strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Diskon Transaksi (Rp)</label>
                        <input type="number" name="discount"
                            id="discount" class="form-control"
                            value="0" min="0">
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total</strong>
                        <h5 class="text-success" id="total">Rp 0</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Bayar (Rp)</label>
                        <input type="number" name="paid_amount"
                            id="paid_amount" class="form-control"
                            min="0" required>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Kembalian</span>
                        <strong id="change">Rp 0</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method"
                            class="form-select" required>
                            <option value="">Pilih Pembayaran</option>
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes"
                            class="form-control" rows="2"></textarea>
                    </div>

                    <button type="submit"
                        class="btn-custom btn-custom-primary w-100"
                        id="checkout-button" disabled>
                        <i class="bi bi-check-circle"></i>
                        Proses Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {
    // Pencarian produk
    const searchInput = document.getElementById('product-search');
    const productItems = document.querySelectorAll('.product-item');
    const noSearchResult = document.getElementById('no-search-result');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        productItems.forEach(function (item) {
            const match = item.dataset.search.includes(keyword);

            item.style.display = match ? '' : 'none';

            if (match) visibleCount++;
        });

        noSearchResult.style.display =
            visibleCount === 0 ? 'block' : 'none';
    });
    
    const cart = {};

    const cartItems = document.getElementById('cart-items');
    const cartInputs = document.getElementById('cart-inputs');
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');
    const discountInput = document.getElementById('discount');
    const paidInput = document.getElementById('paid_amount');
    const changeElement = document.getElementById('change');
    const checkoutButton = document.getElementById('checkout-button');

    function rupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    cartItems.addEventListener('change', function (event) {
        if (event.target.classList.contains('item-discount')) {
            const id = event.target.dataset.id;
            cart[id].discount = Number(event.target.value) || 0;
            renderCart();
        }
    });

    function renderCart() {
        cartItems.innerHTML = '';
        cartInputs.innerHTML = '';

        let subtotal = 0;
        let totalItemDiscount = 0;
        let itemCount = 0;

        Object.values(cart).forEach(function (item) {
            const grossSubtotal = item.price * item.quantity;
            const itemDiscount = Math.min(
                Math.max(Number(item.discount) || 0, 0),
                grossSubtotal
            );

            const itemSubtotal = grossSubtotal - itemDiscount;

            subtotal += grossSubtotal;
            totalItemDiscount += itemDiscount;
            itemCount++;

            cartItems.innerHTML += `
                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>${item.name}</strong>
                            <div class="text-muted small">
                                ${rupiah(item.price)}
                            </div>
                        </div>
                        <button type="button"
                            class="btn btn-sm btn-outline-danger remove-product"
                            data-id="${item.id}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="btn-group btn-group-sm">
                            <button type="button"
                                class="btn btn-outline-secondary decrease"
                                data-id="${item.id}">−</button>

                            <button type="button" class="btn btn-light" disabled>
                                ${item.quantity}
                            </button>

                            <button type="button"
                                class="btn btn-outline-secondary increase"
                                data-id="${item.id}">+</button>
                        </div>

                        <strong>${rupiah(itemSubtotal)}</strong>
                    </div>

                    <div class="mt-2">
                        <label class="form-label small">Diskon produk (Rp)</label>
                        <input type="number"
                            class="form-control form-control-sm item-discount"
                            data-id="${item.id}"
                            min="0"
                            max="${grossSubtotal}"
                            value="${itemDiscount}">
                    </div>
                </div>
            `;

            cartInputs.innerHTML += `
                <input type="hidden"
                    name="items[${item.id}][product_id]"
                    value="${item.id}">

                <input type="hidden"
                    name="items[${item.id}][quantity]"
                    value="${item.quantity}">

                <input type="hidden"
                    name="items[${item.id}][discount]"
                    value="${itemDiscount}">
            `;
        });

        if (itemCount === 0) {
            cartItems.innerHTML = `
                <p class="text-center text-muted py-4">
                    Keranjang masih kosong.
                </p>
            `;
        }

        const discount = Math.min(
            Math.max(Number(discountInput.value) || 0, 0),
            subtotal - totalItemDiscount
        );

        const total = subtotal - totalItemDiscount - discount;
        document.getElementById('item-discount-total').textContent =
            rupiah(totalItemDiscount);
        const paid = Number(paidInput.value) || 0;
        const change = Math.max(paid - total, 0);

        subtotalElement.textContent = rupiah(subtotal);
        totalElement.textContent = rupiah(total);
        changeElement.textContent = rupiah(change);

        checkoutButton.disabled =
            itemCount === 0 || paid < total;
    }


    document.querySelectorAll('.add-product').forEach(function (button) {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const stock = Number(this.dataset.stock);

            if (cart[id]) {
                if (cart[id].quantity >= stock) {
                    alert('Jumlah melebihi stok tersedia!');
                    return;
                }

                cart[id].quantity++;
            } else {
                cart[id] = {
                    id: id,
                    name: this.dataset.name,
                    price: Number(this.dataset.price),
                    stock: stock,
                    quantity: 1
                };
            }

            renderCart();
        });
    });

    cartItems.addEventListener('click', function (event) {
        const id = event.target.closest('button')?.dataset.id;

        if (!id || !cart[id]) return;

        if (event.target.closest('.increase')) {
            if (cart[id].quantity < cart[id].stock) {
                cart[id].quantity++;
            } else {
                alert('Jumlah melebihi stok tersedia!');
            }
        }

        if (event.target.closest('.decrease')) {
            cart[id].quantity--;

            if (cart[id].quantity <= 0) {
                delete cart[id];
            }
        }

        if (event.target.closest('.remove-product')) {
            delete cart[id];
        }

        renderCart();
    });

    discountInput.addEventListener('input', renderCart);
    paidInput.addEventListener('input', renderCart);

    renderCart();
});
</script>
@endpush

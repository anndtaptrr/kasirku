@extends('layouts.app')

@section('title', 'Produk Stok Menipis - KasirKu')
@section('page-title', 'Produk Stok Menipis')
@section('page-subtitle', 'Daftar produk yang perlu segera ditambah stoknya')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Stok Bermasalah</h5>
                <small class="text-muted">
                    Menampilkan {{ $totalProducts }} produk
                </small>
                <small class="text-muted">
                    dengan stok di bawah atau sama dengan batas minimum
                </small>
            </div>

            <a href="{{ route('products.index') }}"
                class="btn-custom btn-custom-light btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <form action="{{ route('products.low-stock') }}" method="GET"
            class="mb-3">

            <div class="row g-2">
                <div class="col-md-4">
                    <select name="status" class="form-select"
                        onchange="this.form.submit()">

                        <option value="">Semua Stok Bermasalah</option>

                        <option value="low"
                            {{ request('status') === 'low' ? 'selected' : '' }}>
                            Stok Menipis
                        </option>

                        <option value="out"
                            {{ request('status') === 'out' ? 'selected' : '' }}>
                            Stok Habis
                        </option>

                    </select>
                </div>
            </div>

        </form>

        @forelse ($products as $product)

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
                        {{ $product->category->name ?? 'Tanpa kategori' }}
                        · SKU: {{ $product->sku }}
                    </small>
                </div>

                <div class="text-end">
                    @if ($product->stock == 0)
                        <span class="badge bg-danger">Habis</span>
                    @else
                        <span class="badge bg-warning text-dark">Menipis</span>
                    @endif

                    <div class="small fw-semibold mt-1">
                        {{ $product->stock }} / {{ $product->minimum_stock }}
                        {{ $product->unit }}
                    </div>
                </div>

                <a href="{{ route('products.edit', $product->id) }}"
                    class="btn btn-sm btn-light">
                    <i class="bi bi-pencil"></i>
                </a>

            </div>

        @empty

            <div class="text-center text-muted py-5">
                <i class="bi bi-check-circle fs-1 text-success"></i>

                <p class="mt-2 mb-0">
                    @if (request('status') === 'out')
                        Tidak ada produk dengan stok habis.
                    @elseif (request('status') === 'low')
                        Tidak ada produk dengan stok menipis.
                    @else
                        Tidak ada produk dengan stok bermasalah.
                    @endif
                </p>
            </div>

        @endforelse

        <div class="mt-4">
            {{ $products->links() }}
        </div>

    </div>
</div>

@endsection
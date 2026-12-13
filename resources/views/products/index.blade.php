@extends('layouts.app')

@section('title', 'Daftar Produk - KasirKu')
@section('page-title', 'Produk')
@section('page-subtitle', 'Kelola data produk toko')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="mb-1">Daftar Produk</h5>
                <p class="text-muted mb-0">Total {{ $products->total() }} produk</p>
            </div>

            <a href="{{ route('products.create') }}"
                class="btn-custom btn-custom-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Produk
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->sku }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        width="45"
                                        height="45"
                                        class="rounded-3"
                                        style="object-fit: cover;">
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px; background: #f0f4f0;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif

                                <span>{{ $product->name }}</span>
                            </div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>Rp{{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        <td>
                            @if ($product->stock <= $product->minimum_stock)
                                <span class="text-danger fw-semibold">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                            @else
                                {{ $product->stock }} {{ $product->unit }}
                            @endif
                        </td>
                        <td>
                            @if ($product->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}"
                                class="btn-custom btn-custom-light btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn-custom btn-custom-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-custom btn-custom-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada produk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
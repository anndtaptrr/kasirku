
@extends('layouts.app')

@section('title', 'Daftar Kategori - KasirKu')
@section('page-title', 'Kategori Produk')
@section('page-subtitle', 'Kelola kategori produk toko')

@section('content')

<div class="table-card-custom">

    <!-- Header tabel -->
    <div class="table-header-control">
        <div>
            <h5 class="fw-bold mb-1">Daftar Kategori</h5>
            <small class="text-muted">
                Total {{ $categories->total() }} kategori
            </small>
        </div>

        <a href="{{ route('categories.create') }}"
            class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i>
            Tambah Kategori
        </a>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
        <table class="table-custom">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                        </td>

                        <td class="table-product-name">
                            {{ $category->name }}
                        </td>

                        <td>
                            {{ $category->description ?? '-' }}
                        </td>

                        <td>
                            {{ $category->created_at->format('d/m/Y') }}
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="table-btn-action"
                                   title="Edit kategori">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="table-btn-action delete"
                                            title="Hapus kategori">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="mt-2 mb-0 text-muted">
                                Belum ada kategori.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="table-footer-control">
        <span class="table-pagination-info">
            Menampilkan {{ $categories->firstItem() ?? 0 }}
            sampai {{ $categories->lastItem() ?? 0 }}
            dari {{ $categories->total() }} kategori
        </span>

        {{ $categories->links() }}
    </div>

</div>

@endsection

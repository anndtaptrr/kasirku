
@extends('layouts.app')

@section('title', 'Tambah Kategori - KasirKu')
@section('page-title', 'Tambah Kategori')
@section('page-subtitle', 'Tambahkan kategori produk baru')

@section('content')

<div class="row">
    <div class="col-12 col-lg-12">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Informasi Kategori</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Makanan"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan deskripsi kategori..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Kategori
                        </button>

                        <a href="{{ route('categories.index') }}"
                            class="btn-custom btn-custom-light">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection

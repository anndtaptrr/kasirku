
@extends('layouts.app')

@section('title', 'Edit Kategori - KasirKu')
@section('page-title', 'Edit Kategori')
@section('page-subtitle', 'Perbarui informasi kategori produk')

@section('content')

<div class="row">
    <div class="col-12 col-lg-12">

        <div class="card border-light shadow-sm p-4">

            <h5 class="card-title mb-4">Informasi Kategori</h5>

            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $category->name) }}"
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
                    >{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn-custom btn-custom-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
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

@endsection

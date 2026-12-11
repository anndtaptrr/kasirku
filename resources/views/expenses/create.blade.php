
@extends('layouts.app')

@section('title', 'Tambah Pengeluaran - KasirKu')
@section('page-title', 'Tambah Pengeluaran')
@section('page-subtitle', 'Catat pengeluaran baru toko')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">Form Pengeluaran</h5>
        <small class="text-muted">Lengkapi informasi pengeluaran di bawah ini.</small>
    </div>

    <div class="card-body p-4">

        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- KATEGORI --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Kategori Pengeluaran <span class="text-danger">*</span>
                    </label>

                    <select name="category"
                        class="form-select @error('category') is-invalid @enderror"
                        required>
                        <option value="">Pilih Kategori</option>
                        <option value="Pembelian Stok" {{ old('category') == 'Pembelian Stok' ? 'selected' : '' }}>Pembelian Stok</option>
                        <option value="Listrik" {{ old('category') == 'Listrik' ? 'selected' : '' }}>Listrik</option>
                        <option value="Air" {{ old('category') == 'Air' ? 'selected' : '' }}>Air</option>
                        <option value="Transportasi" {{ old('category') == 'Transportasi' ? 'selected' : '' }}>Transportasi</option>
                        <option value="Operasional" {{ old('category') == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                        <option value="Perawatan" {{ old('category') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                        <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>

                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TANGGAL --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tanggal Pengeluaran <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                        name="expense_date"
                        class="form-control @error('expense_date') is-invalid @enderror"
                        value="{{ old('expense_date', date('Y-m-d')) }}"
                        required>

                    @error('expense_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KETERANGAN --}}
                <div class="col-md-12">
                    <label class="form-label fw-semibold">
                        Keterangan <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Contoh: Pembelian stok Indomie"
                        value="{{ old('description') }}"
                        required>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- NOMINAL --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Nominal Pengeluaran <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number"
                            name="amount"
                            class="form-control @error('amount') is-invalid @enderror"
                            placeholder="Contoh: 150000"
                            min="1"
                            step="1"
                            value="{{ old('amount') }}"
                            required>
                    </div>

                    @error('amount')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- CATATAN --}}
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Catatan Tambahan</label>

                    <textarea name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('expenses.index') }}"
                    class="btn-custom btn-custom-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Pengeluaran
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

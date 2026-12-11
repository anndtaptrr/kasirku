
@extends('layouts.app')

@section('title', 'Edit Pengeluaran - KasirKu')
@section('page-title', 'Edit Pengeluaran')
@section('page-subtitle', 'Perbarui informasi pengeluaran toko')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">Form Edit Pengeluaran</h5>
        <small class="text-muted">Ubah informasi pengeluaran di bawah ini.</small>
    </div>

    <div class="card-body p-4">

        <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori Pengeluaran *</label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach (['Pembelian Stok', 'Listrik', 'Air', 'Transportasi', 'Operasional', 'Perawatan', 'Lainnya'] as $category)
                            <option value="{{ $category }}"
                                {{ old('category', $expense->category) == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Pengeluaran *</label>
                    <input type="date"
                        name="expense_date"
                        class="form-control @error('expense_date') is-invalid @enderror"
                        value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                        required>
                    @error('expense_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Keterangan *</label>
                    <input type="text"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        value="{{ old('description', $expense->description) }}"
                        required>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nominal Pengeluaran *</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number"
                            name="amount"
                            class="form-control @error('amount') is-invalid @enderror"
                            min="1"
                            step="1"
                            value="{{ old('amount', $expense->amount) }}"
                            required>
                    </div>
                    @error('amount')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Catatan Tambahan</label>
                    <textarea name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Catatan tambahan (opsional)">{{ old('notes', $expense->notes) }}</textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('expenses.index') }}" class="btn-custom btn-custom-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

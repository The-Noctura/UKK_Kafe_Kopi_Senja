@extends('layouts.dashboard')

@section('title', 'Edit Bahan')

@section('content')
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Bahan</div>
        <h1 class="fw-bold">Edit Bahan</h1>
    </div>

    <div class="col-lg-6">
        <form action="{{ route('manajer.ingredient.update', $ingredient) }}" method="POST">
            @csrf
            {{-- browser hanya mengenal GET/POST, jadi PUT ditandai lewat @method --}}
            @method('PUT')

            {{-- nama bahan: old() dipakai saat validasi gagal, kalau tidak ada pakai data dari database --}}
            <div class="mb-3">
                <label for="ingredient_name" class="form-label font-monospace fw-semibold small">Nama Bahan</label>
                <input type="text" id="ingredient_name" name="ingredient_name"
                    value="{{ old('ingredient_name', $ingredient->ingredient_name) }}"
                    class="form-control form-control-lg border-2 border-dark rounded-3 @error('ingredient_name') is-invalid @enderror"
                    required>
                @error('ingredient_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- satuan: hanya ditampilkan, tidak punya name sehingga tidak ikut dikirim --}}
            <div class="mb-3">
                <label for="unit" class="form-label font-monospace fw-semibold small">Satuan</label>
                <input type="text" id="unit" value="{{ $ingredient->unit }}"
                    class="form-control border-2 border-dark rounded-3 bg-body-secondary" readonly>
                <div class="form-text">Satuan tidak bisa diubah.</div>
            </div>

            {{-- stok minimum --}}
            <div class="mb-3">
                <label for="min_stock" class="form-label font-monospace fw-semibold small">Stok Minimum</label>
                <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock', $ingredient->min_stock) }}"
                    min="0" step="0.01"
                    class="form-control form-control-lg border-2 border-dark rounded-3 @error('min_stock') is-invalid @enderror"
                    required>
                @error('min_stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- harga: opsional --}}
            <div class="mb-3">
                <label for="current_price" class="form-label font-monospace fw-semibold small">
                    Harga per satuan <span class="fw-normal text-secondary">(opsional)</span>
                </label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text border-2 border-dark rounded-start-3 font-monospace">Rp</span>
                    <input type="number" id="current_price" name="current_price"
                        value="{{ old('current_price', $ingredient->current_price) }}" min="0" step="0.01"
                        class="form-control border-2 border-dark rounded-end-3 @error('current_price') is-invalid @enderror"
                        placeholder="Contoh: 22">
                </div>
                @error('current_price')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Batal hanya link kembali, tidak mengirim apa pun --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('manajer.ingredient') }}" class="btn btn-outline-dark border-2 rounded-3">Batal</a>
                <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Bahan</button>
            </div>
        </form>
    </div>
@endsection

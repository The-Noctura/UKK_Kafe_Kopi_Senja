@extends('layouts.dashboard')

@section('title', 'Tambah Bahan')

@section('content')
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Bahan</div>
        <h1 class="fw-bold">Tambah Bahan</h1>
    </div>

    <div class="col-lg-6">
        <form action="{{ route('manajer.ingredient.store') }}" method="POST">
            @csrf

            {{-- nama bahan: old() mengisi ulang input saat validasi gagal --}}
            <div class="mb-3">
                <label for="ingredient_name" class="form-label font-monospace fw-semibold small">Nama Bahan</label>
                <input type="text" id="ingredient_name" name="ingredient_name" value="{{ old('ingredient_name') }}"
                    class="form-control form-control-lg border-2 border-dark rounded-3 @error('ingredient_name') is-invalid @enderror"
                    placeholder="Contoh : Fresh Milk Pasteurasi" required>
                @error('ingredient_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- satuan: dipilih di sini, setelah disimpan tidak bisa diubah lagi --}}
            <div class="mb-3">
                <label for="unit" class="form-label font-monospace fw-semibold small">Satuan</label>
                <select name="unit" id="unit"
                    class="form-select border-2 border-dark rounded-3 @error('unit') is-invalid @enderror" required>
                    <option value="" disabled @selected(!old('unit'))>Pilihan</option>
                    @foreach (['g', 'ml', 'pcs'] as $unit)
                        <option value="{{ $unit }}" @selected(old('unit') === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
                @error('unit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- stok minimum --}}
            <div class="mb-3">
                <label for="min_stock" class="form-label font-monospace fw-semibold small">Stok Minimum</label>
                <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock') }}" min="0"
                    step="0.01"
                    class="form-control form-control-lg border-2 border-dark rounded-3 @error('min_stock') is-invalid @enderror"
                    placeholder="Contoh: 1000" required>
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
                    <input type="number" id="current_price" name="current_price" value="{{ old('current_price') }}"
                        min="0" step="0.01"
                        class="form-control border-2 border-dark rounded-end-3 @error('current_price') is-invalid @enderror"
                        placeholder="Contoh: 22">
                </div>
                @error('current_price')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-text mb-3">Stok awal tidak diisi di sini. Catat dari halaman stok.</div>

            {{-- Batal hanya link kembali, tidak mengirim apa pun --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('manajer.ingredient') }}" class="btn btn-outline-dark border-2 rounded-3">Batal</a>
                <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Bahan</button>
            </div>
        </form>
    </div>
@endsection

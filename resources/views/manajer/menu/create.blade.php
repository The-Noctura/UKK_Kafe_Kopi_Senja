@extends('layouts.dashboard')

@section('title', 'Tambah Menu')

@section('content')
    {{-- header: label kecil + judul --}}
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Menu</div>
        <h1 class="fw-bold">Tambah Menu</h1>
    </div>

    <form action="{{ route('manajer.menu.store') }}" method="POST" class="border border-2 border-dark rounded-4 p-4"
        style="max-width: 600px">
        @csrf

        {{-- Nama Menu --}}
        <div class="mb-3">
            <label for="menu_name" class="form-label font-monospace text-uppercase small">Nama Menu</label>
            <input type="text" id="menu_name" name="menu_name" value="{{ old('menu_name') }}"
                class="form-control form-control-lg border-2 border-dark rounded-3 @error('menu_name') is-invalid @enderror"
                placeholder="Contoh: Es Kopi Susu">
            @error('menu_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Resep (opsional) --}}
        <div class="mb-3">
            <label for="recipe_id" class="form-label font-monospace text-uppercase small">
                Resep <span class="fw-normal text-secondary">(opsional)</span>
            </label>
            <select name="recipe_id" id="recipe_id"
                class="form-select form-select-lg border-2 border-dark rounded-3 @error('recipe_id') is-invalid @enderror">
                {{-- value kosong -> dikirim "" -> Laravel ubah jadi null -> lolos 'nullable' --}}
                <option value="">Tanpa Resep</option>
                @foreach ($recipes as $recipe)
                    <option value="{{ $recipe->id }}" @selected(old('recipe_id') == $recipe->id)>
                        {{ $recipe->recipe_name }}
                    </option>
                @endforeach
            </select>
            @error('recipe_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Kategori --}}
        <div class="mb-3">
            <label for="kategori" class="form-label font-monospace text-uppercase small">Kategori</label>
            <select name="kategori" id="kategori"
                class="form-select form-select-lg border-2 border-dark rounded-3 @error('kategori') is-invalid @enderror">
                <option value="" disabled @selected(!old('kategori'))>Pilihan</option>
                @foreach (['Makanan', 'Minuman'] as $kategori)
                    <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Harga Jual --}}
        <div class="mb-4">
            <label for="selling_price" class="form-label font-monospace text-uppercase small">Harga Jual</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text border-2 border-dark rounded-start-3 font-monospace">Rp</span>
                <input type="number" id="selling_price" name="selling_price" value="{{ old('selling_price') }}"
                    min="0" step="0.01"
                    class="form-control border-2 border-dark rounded-end-3 @error('selling_price') is-invalid @enderror"
                    placeholder="Contoh: 25000">
            </div>
            {{-- d-block karena .invalid-feedback di dalam input-group tidak otomatis tampil --}}
            @error('selling_price')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Batal = link biasa, bukan tombol dismiss --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('manajer.menu') }}" class="btn btn-outline-dark border-2 rounded-3">Batal</a>
            <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Menu</button>
        </div>
    </form>
@endsection

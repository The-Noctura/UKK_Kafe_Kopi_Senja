@extends('layouts.dashboard')

@section('title', 'Edit Resep')

@section('content')
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Resep</div>
        <h1 class="fw-bold">Edit Resep</h1>
    </div>

    <div class="col-lg-8">
        <form action="{{ route('manajer.recipe.update', $recipe) }}" method="POST">
            @csrf
            {{-- browser hanya mengenal GET/POST, jadi PUT ditandai lewat @method --}}
            @method('PUT')

            {{-- nama resep: old() saat validasi gagal, kalau tidak ada pakai data dari database --}}
            <div class="mb-4">
                <label for="recipe_name" class="form-label font-monospace fw-semibold small">Nama Resep</label>
                <input type="text" name="recipe_name" id="recipe_name"
                    value="{{ old('recipe_name', $recipe->recipe_name) }}"
                    class="form-control form-control-lg border-2 border-dark rounded-3 @error('recipe_name') is-invalid @enderror"
                    required>
                @error('recipe_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- bahan-bahan --}}
            <div class="d-flex align-items-center justify-content-between mb-2">
                <label class="form-label font-monospace fw-semibold small mb-0">Bahan-Bahan</label>
                <button type="button" id="btn-tambah-bahan" class="btn btn-outline-dark border-2 rounded-3 small">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Bahan
                </button>
            </div>

            @error('ingredients')
                <div class="text-danger small font-monospace mb-2">{{ $message }}</div>
            @enderror

            {{-- baris awal ($rows dari controller): bahan lama resep ini --}}
            <div id="daftar-bahan">
                @foreach ($rows as $key => $row)
                    @include('manajer.recipe._ingredient_row', [
                        'key' => $key,
                        'selectedId' => $row['ingredient_id'] ?? null,
                        'amount' => $row['amount'] ?? null,
                    ])
                @endforeach
            </div>

            {{-- cetakan baris baru: tidak tampil, hanya disalin JS saat Tambah Bahan diklik --}}
            <template id="template-bahan">
                @include('manajer.recipe._ingredient_row', ['key' => '__KEY__'])
            </template>

            {{-- Batal hanya link kembali, tidak mengirim apa pun --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('manajer.recipe') }}" class="btn btn-outline-dark border-2 rounded-3">Batal</a>
                <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Resep</button>
            </div>
        </form>
    </div>
@endsection

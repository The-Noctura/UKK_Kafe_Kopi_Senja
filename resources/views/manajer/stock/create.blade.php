@extends('layouts.dashboard')

@section('title', 'Catat Stok Masuk')

@section('content')
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Stok</div>
        <h1 class="fw-bold">Catat Stok Masuk</h1>
    </div>

    <div class="col-lg-8">
        <form action="{{ route('manajer.stock.store') }}" method="POST">
            @csrf

            {{-- tanggal: default hari ini, tapi bisa diubah --}}
            <div class="mb-4">
                <label for="stock_date_in" class="form-label font-monospace fw-semibold small">Tanggal Stok Masuk</label>
                <input type="date" name="stock_date_in" id="stock_date_in"
                    value="{{ old('stock_date_in', now()->format('Y-m-d')) }}"
                    class="form-control form-control-lg border-2 border-dark rounded-3 @error('stock_date_in') is-invalid @enderror"
                    required>
                @error('stock_date_in')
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

            {{-- error umum, misalnya belum ada bahan --}}
            @error('ingredients')
                <div class="text-danger small font-monospace mb-2">{{ $message }}</div>
            @enderror

            {{-- daftar baris: dari old() jika validasi gagal, kalau tidak satu baris kosong --}}
            <div id="daftar-bahan">
                @forelse (old('ingredients', []) as $key => $row)
                    @include('manajer.stock._ingredient_row', [
                        'key' => $key,
                        'selectedId' => $row['ingredient_id'] ?? null,
                        'quantity' => $row['quantity'] ?? null,
                    ])
                @empty
                    @include('manajer.stock._ingredient_row', ['key' => 0])
                @endforelse
            </div>

            {{-- cetakan baris baru: tidak tampil, hanya disalin JS saat Tambah Bahan diklik --}}
            <template id="template-bahan">
                @include('manajer.stock._ingredient_row', ['key' => '__KEY__'])
            </template>

            {{-- Batal hanya link kembali, tidak mengirim apa pun --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('manajer.stock') }}" class="btn btn-outline-dark border-2 rounded-3">Batal</a>
                <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Stok Masuk</button>
            </div>
        </form>
    </div>
@endsection

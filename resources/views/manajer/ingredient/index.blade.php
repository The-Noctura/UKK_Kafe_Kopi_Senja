@extends('layouts.dashboard')

@section('title', 'Bahan')

@section('content')
    {{-- header halaman: judul + 2 tombol --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-6">Bahan</h1>

        <div class="d-flex gap-2">
            {{-- tombol sinkronisasi api dalam bentuk form post karena memicu aksi bukan sekedar pindah halaman --}}
            <form action="{{ route('manajer.ingredient.sync') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-dark border-2 rounded-3">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
            </form>

            {{-- tombol trigger tambah bahan --}}
            <a href="{{ route('manajer.ingredient.create') }}"
                class="btn btn-dark rounded-3 font-monospace text-uppercase small">
                <i class="bi bi-plus-lg me-1"></i>Tambah Bahan
            </a>
        </div>
    </div>

    {{-- Kartu ringkasa / status box --}}

    <div class="row g-3 mb-4">
        {{-- total bahan aktif --}}
        <div class="col-6">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Total Bahan Aktif</span>
                        <i class="bi bi-archive"></i>
                    </div>
                    <span class="display-6 fw-bold font-monospace">{{ $totalAktif }}</span>
                    <span class="text-secondary ms-1">Bahan Terdaftart</span>
                </div>
            </div>
        </div>

        {{-- Stok menipis --}}
        <div class="col-6">
            <div class="card border border-2 border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom p-1 mb-2">
                        <span class="font-monosspace text-uppercase small">
                            <span class="d-inline-block bg-warning rounded-circle p-1 me-1"></span>Stok Menipis
                        </span>
                        <i class="bi bi-exclamation-triangle text-warning emphasis"></i>
                    </div>
                    <span
                        class="display-6 fw-bold font-monospace text-warning emphasis">{{ sprintf('%02d', $totalMenipis) }}
                    </span>
                    <span class="text-warning-emphasis ms-1">Perlu Pengadaan Segera</span>
                </div>
            </div>
        </div>
    </div>

    {{-- table bahan --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Nama Bahan</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-end">Stok Saat Ini</th>
                    <th class="text-end">Stok Min</th>
                    <th class="text-end">Harga / Satuan</th>
                    <th>Terakhir Update</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($ingredientPaginate as $ingredient)
                    {{-- aturan untuk menentukan indikator warning pada baris bahan serta styling --}}
                    @php
                        $menipis = $ingredient->stock <= $ingredient->min_stock;
                    @endphp

                    {{-- jika menipis = tr maka tr punya class table-waring jika tidak maka kosong --}}
                    <tr class="{{ $menipis ? 'table-warning' : '' }}">

                        {{-- nomor urut + menjaga tetap berlanjut antar halaman pagination --}}
                        <td class="font-monospace text-secondary">
                            {{ sprintf('%02d', $ingredientPaginate->firstItem() + $loop->index) }}
                        </td>

                        {{-- nama + badge --}}
                        <td>
                            <span class="fw-semibold">{{ $ingredient->ingredient_name }}</span>
                            @if ($menipis)
                                <span
                                    class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning font-monospace ms-1">
                                    <i class="bi bi-circle-fill small me-1"></i>Menipis
                                </span>
                            @else
                                <span
                                    class="badge rounded-pill bg-white text-dark border border-dark font-monospace ms-1">Normal</span>
                            @endif
                        </td>

                        {{-- satuan dalam pill --}}
                        <td class="text-center">
                            <span
                                class="badge rounded-pill bg-white text-dark border border-dark font-monospace">{{ $ingredient->unit }}</span>
                        </td>

                        {{-- stok saat ini --}}
                        <td class="text-end font-monospace fw-bold {{ $menipis ? 'text-warning-emphasis' : '' }}">
                            {{ (float) $ingredient->qty }} {{ $ingredient->unit }}
                        </td>

                        {{-- stock_minimum --}}
                        <td class="text-end font-monospace text-secondary">
                            {{ $ingredient->minQty }} {{ $ingredient->unit }}
                        </td>

                        {{-- harga per satuan --}}
                        <td class="text-end font-monospace">
                            @if ($ingredient->current_price === null)
                                {{-- harga belum pernah diisi: tampilkan strip, bukan "Rp 0" --}}
                                <span class="text-secondary">-</span>
                            @else
                                {{-- 2 desimal supaya angka di layar sama persis dengan yang tersimpan di database --}}
                                <span class="fw-bold">Rp
                                    {{ number_format($ingredient->current_price, 2, ',', '.') }}</span>
                                <span class="text-secondary small">{{ $ingredient->unit }}</span>
                            @endif
                        </td>
                        {{-- tanggal harga terakhir diperbarui (dari supplier lewat sinkronisasi) --}}
                        <td class="font-monospace small text-secondary">
                            @if ($ingredient->price_updated_at === null)
                                {{-- bahan ini belum pernah disinkronkan, nilainya NULL --}}
                                -
                            @else
                                {{-- jam selalu 00:00 karena yang disimpan hanya tanggal dari supplier, jadi cukup tampilkan tanggalnya --}}
                                {{ $ingredient->price_updated_at->translatedFormat('d M Y') }}
                            @endif
                        </td>

                        {{-- tombol Aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                {{-- tombol Edit Bahan --}}
                                <a href="{{ route('manajer.ingredient.edit', $ingredient) }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Edit</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- pagination --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
        {{ $ingredientPaginate->links('pagination::bootstrap-5') }}
    </div>


@endsection

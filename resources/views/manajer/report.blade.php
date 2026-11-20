@extends('layouts.dashboard')

@section('title', 'Laporan')

@section('content')
    {{-- header halaman: hanya judul --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-0">Laporan</h1>
    </div>

    {{-- bagian 1: penjualan per menu --}}
    <div class="font-monospace text-uppercase small mb-2">Penjualan per Menu</div>

    {{-- filter tanggal: form GET, jadi tanggalnya tampil di URL dan ikut terbawa saat pindah halaman --}}
    <form method="GET" action="{{ route('manajer.report') }}" class="d-flex align-items-center gap-2 mb-2">
        <label for="dari" class="font-monospace text-uppercase small">Dari</label>
        <input type="date" id="dari" name="dari" value="{{ $tanggalDari }}"
            class="form-control form-control-sm border-dark rounded-3 w-auto">

        <label for="sampai" class="font-monospace text-uppercase small">Sampai</label>
        <input type="date" id="sampai" name="sampai" value="{{ $tanggalSampai }}"
            class="form-control form-control-sm border-dark rounded-3 w-auto">

        <button type="submit" class="btn btn-sm btn-dark rounded-3 font-monospace text-uppercase">Terapkan</button>
    </form>

    {{-- keterangan supaya manajer tahu pesanan Baru dan Diproses belum ikut dihitung --}}
    <div class="text-secondary small mb-3">Hanya pesanan berstatus Selesai.</div>

    {{-- tabel penjualan per menu --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th class="text-end">Pendapatan</th>
                    <th class="text-end">Margin</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penjualanPerMenu as $baris)
                    <tr>
                        {{-- nomor urut, tetap berlanjut antar halaman paginasi --}}
                        <td class="font-monospace text-secondary">
                            {{ sprintf('%02d', $penjualanPerMenu->firstItem() + $loop->index) }}
                        </td>
                        <td><span class="fw-semibold">{{ $baris->nama_menu }}</span></td>
                        <td class="text-end font-monospace">Rp {{ number_format($baris->pendapatan, 0, ',', '.') }}</td>
                        <td class="text-end font-monospace">Rp {{ number_format($baris->margin, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    {{-- tidak ada penjualan Selesai pada rentang tanggal ini --}}
                    <tr>
                        <td colspan="4" class="text-center text-secondary">
                            Belum ada penjualan pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- paginasi tabel penjualan --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
        {{ $penjualanPerMenu->links('pagination::bootstrap-5') }}
    </div>

    {{-- bagian 2: bahan menipis (tidak terpengaruh filter tanggal, karena ini kondisi stok sekarang) --}}
    <div class="font-monospace text-uppercase small mt-5 mb-2">Bahan Menipis</div>

    {{-- tabel bahan menipis --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Nama Bahan</th>
                    <th class="text-end">Stok</th>
                    <th class="text-end">Stok Minimum</th>
                    <th class="text-center">Satuan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($bahanMenipis as $bahan)
                    <tr>
                        <td class="font-monospace text-secondary">
                            {{ sprintf('%02d', $bahanMenipis->firstItem() + $loop->index) }}
                        </td>
                        <td><span class="fw-semibold">{{ $bahan->ingredient_name }}</span></td>
                        {{-- qty dan minQty adalah accessor di model Ingredient: angka tanpa nol di belakang, koma desimal --}}
                        <td class="text-end font-monospace">{{ $bahan->qty }}</td>
                        <td class="text-end font-monospace">{{ $bahan->minQty }}</td>
                        <td class="text-center font-monospace">{{ $bahan->unit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary">Tidak ada bahan yang menipis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- paginasi tabel bahan --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
        {{ $bahanMenipis->links('pagination::bootstrap-5') }}
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Detail Stok Masuk')

@section('content')
    {{-- header: label kecil + tanggal, tombol Kembali (tanpa Edit, stok tidak bisa diubah) --}}
    <div class="d-flex justify-content-between align-items-start pb-3 mb-4 border-bottom border-dark">
        <div>
            <div class="font-monospace text-uppercase text-secondary small">Detail Stok Masuk</div>
            <h1 class="fw-bold mb-1">{{ $stockInLog->stock_date_in->translatedFormat('d F Y') }}</h1>
        </div>

        <a href="{{ route('manajer.stock') }}"
            class="btn btn-outline-dark border-2 rounded-3 font-monospace text-uppercase small">Kembali</a>
    </div>

    {{-- bahan yang masuk --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Bahan</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-center">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stockInLog->stockDetail as $detail)
                    <tr>
                        <td class="font-monospace text-secondary">{{ sprintf('%02d', $loop->iteration) }}</td>
                        <td class="fw-semibold">{{ $detail->ingredient->ingredient_name }}</td>
                        {{-- buang nol di belakang koma: 500,000 tampil 500 --}}
                        <td class="text-end font-monospace">
                            {{ rtrim(rtrim(number_format($detail->quantity, 3, ',', '.'), '0'), ',') }}</td>
                        <td class="text-center font-monospace">{{ $detail->ingredient->unit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

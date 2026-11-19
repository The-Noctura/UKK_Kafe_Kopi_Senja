@extends('layouts.dashboard')

@section('title', 'Stok Masuk')

@section('content')
    {{-- header halaman --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-3">Stok Masuk</h1>

        <a href="{{ route('manajer.stock.create') }}" class="btn btn-dark rounded-3 font-monospace text-uppercase small">
            <i class="bi bi-plus-lg me-1"></i>Catat Stok Masuk
        </a>
    </div>

    {{-- tabel stok masuk --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Tanggal Stok Masuk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($stockInLogs as $stockInLog)
                    <tr>
                        {{-- nomor urut yang berlanjut saat paginate --}}
                        <td class="font-monospace text-secondary">
                            {{ sprintf('%02d', $stockInLogs->firstItem() + $loop->index) }}
                        </td>
                        <td class="fw-semibold">{{ $stockInLog->stock_date_in->translatedFormat('d F Y') }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('manajer.stock.show', $stockInLog) }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Detail</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary py-4">Belum ada catatan stok masuk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
            {{ $stockInLogs->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

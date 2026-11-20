@extends('layouts.dashboard')

@section('title', 'Pesanan')

@section('content')
    {{-- header halaman: judul + tombol buat pesanan --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-0">Pesanan</h1>

        <a href="{{ route('kasir.transaction.create') }}" class="btn btn-dark rounded-3 font-monospace text-uppercase small">
            <i class="bi bi-plus-lg me-1"></i>Buat Pesanan
        </a>
    </div>

    {{-- filter tanggal: form GET, jadi tanggal masuk ke URL (?tanggal=...) dan tidak perlu @csrf --}}
    <form action="{{ route('kasir.transaction') }}" method="GET" class="d-flex align-items-center gap-2 mb-3">
        <label for="tanggal" class="font-monospace text-uppercase small">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" value="{{ $tanggalDipilih }}"
            class="form-control w-auto border-2 border-dark rounded-3" required>
        <button type="submit" class="btn btn-outline-dark border-2 rounded-3 font-monospace text-uppercase small">
            Tampilkan
        </button>
    </form>
    {{-- tabel pesanan: satu baris = satu pesanan --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Jam</th>
                    <th class="text-center">Meja</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Pembayaran</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                {{-- forelse = foreach yang punya cabang @empty untuk kondisi data kosong --}}
                @forelse ($pesanan as $transaction)
                    <tr>
                        {{-- nomor pesanan dari id, jadi tetap sama walau halaman atau tanggal berganti --}}
                        <td class="font-monospace">{{ sprintf('#%04d', $transaction->id) }}</td>

                        {{-- tanggalnya sudah ada di filter, jadi baris cukup menampilkan jam --}}
                        <td class="font-monospace text-secondary">{{ $transaction->transaction_date->format('H.i') }}</td>

                        {{-- pesanan lama dibuat sebelum ada nomor meja, jadi kosongnya ditampilkan sebagai "-" --}}
                        <td class="text-center font-monospace">{{ $transaction->table_number ?? '-' }}</td>

                        {{-- 3 desimal lalu nol di belakang dibuang, jadi total tampil persis seperti tersimpan --}}
                        <td class="text-end font-monospace">
                            <span class="fw-bold">Rp
                                {{ rtrim(rtrim(number_format($transaction->total, 3, ',', '.'), '0'), ',') }}</span>
                        </td>

                        <td class="text-center"><span class="font-monospace">{{ $transaction->payment_method }}</span></td>

                        {{-- warna badge mengikuti status: Baru (biru), Diproses (kuning), Selesai (hijau), selain itu Dibatalkan (merah) --}}
                        <td class="text-center">
                            @if ($transaction->status === 'Baru')
                                <span
                                    class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info font-monospace">Baru</span>
                            @elseif ($transaction->status === 'Diproses')
                                <span
                                    class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning font-monospace">Diproses</span>
                            @elseif ($transaction->status === 'Selesai')
                                <span
                                    class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success font-monospace">Selesai</span>
                            @else
                                <span
                                    class="badge rounded-pill bg-danger-subtle text-danger-emphasis border border-danger font-monospace">Dibatalkan</span>
                            @endif
                        </td>

                        {{-- tombol aksi: Struk selalu ada, tombol lainnya mengikuti status pesanan --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('kasir.transaction.show', $transaction) }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Struk</a>

                                @if ($transaction->status === 'Baru')
                                    {{-- Baru: boleh diproses, atau dibatalkan --}}
                                    <form method="POST" action="{{ route('kasir.transaction.status', $transaction) }}">
                                        @csrf
                                        @method('PATCH')
                                        {{-- status tujuan dikirim lewat input tersembunyi, bukan "maju satu langkah" --}}
                                        <input type="hidden" name="status" value="Diproses">
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Proses</button>
                                    </form>

                                    {{-- confirm() = jendela konfirmasi bawaan browser; Batal berarti form tidak terkirim --}}
                                    <form method="POST" action="{{ route('kasir.transaction.cancel', $transaction) }}"
                                        onsubmit="return confirm('Batalkan pesanan ini? Stok bahan akan dikembalikan.')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 font-monospace text-uppercase">Batalkan</button>
                                    </form>
                                @elseif ($transaction->status === 'Diproses')
                                    {{-- Diproses: hanya boleh diselesaikan --}}
                                    <form method="POST" action="{{ route('kasir.transaction.status', $transaction) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Selesai">
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-success rounded-3 font-monospace text-uppercase">Selesai</button>
                                    </form>
                                @endif
                                {{-- Selesai dan Dibatalkan: hanya tombol Struk --}}
                            </div>
                        </td>
                    </tr>
                @empty
                    {{-- colspan 7 = sel ini melebar menutupi ketujuh kolom --}}
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada pesanan pada tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- pagination: sama dengan halaman menu manajer --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
        {{ $pesanan->links('pagination::bootstrap-5') }}
    </div>
@endsection

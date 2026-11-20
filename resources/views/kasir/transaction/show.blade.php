@extends('layouts.dashboard')

@section('title', 'Struk Pesanan')

@section('content')
    @php
        // ubah angka jadi teks apa adanya: titik ribuan, koma desimal, nol di belakang dibuang
        $formatAngka = function ($nilai) {
            // 3 desimal sesuai kolom database, misalnya 2950 menjadi "2.950,000"
            $teks = number_format($nilai, 3, ',', '.');

            // buang nol di belakang, lalu koma yang tersisa: "2.950,000" menjadi "2.950"
            return rtrim(rtrim($teks, '0'), ',');
        };
    @endphp

    {{-- header halaman: label kecil + judul, tombol Kembali di kanan --}}
    <div class="d-flex justify-content-between align-items-end pb-3 mb-4 border-bottom border-dark">
        <div>
            <div class="font-monospace text-uppercase text-secondary small">Data Pesanan</div>
            <h1 class="fw-bold mb-0">Struk Pesanan</h1>
        </div>

        {{-- kembali ke daftar pesanan pada tanggal pesanan ini, bukan ke hari ini --}}
        <a href="{{ route('kasir.transaction', ['tanggal' => $transaction->transaction_date->toDateString()]) }}"
            class="btn btn-outline-dark border-2 rounded-3">Kembali</a>
    </div>

    <div class="col-lg-8">
        {{-- header struk: semua data berasal dari tabel transactions --}}
        <div class="d-flex flex-wrap gap-5 mb-4">
            <div>
                <div class="font-monospace text-uppercase text-secondary small">No. Pesanan</div>
                <div class="fs-5 fw-semibold font-monospace">{{ sprintf('#%04d', $transaction->id) }}</div>
            </div>
            <div>
                <div class="font-monospace text-uppercase text-secondary small">Tanggal</div>
                <div class="fs-5 fw-semibold">{{ $transaction->transaction_date->translatedFormat('j F Y, H.i') }}</div>
            </div>
            <div>
                <div class="font-monospace text-uppercase text-secondary small">Nama Pemesan</div>
                <div class="fs-5 fw-semibold">{{ $transaction->customer_name }}</div>
            </div>
        </div>
        {{-- satu tabel: tbody = rincian menu, tfoot = rangkuman biaya dan metode bayar --}}
        <div class="rounded-4 border overflow-hidden">
            <table class="table table-bordered border-dark align-middle mb-0">
                <thead class="table-dark font-monospace text-uppercase small">
                    <tr>
                        <th>Menu</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($transaction->transactionDetails as $detail)
                        <tr>
                            {{-- nama dan harga dibaca dari transaction_details (salinan saat pesanan dibuat), bukan dari tabel menus --}}
                            <td><span class="fw-semibold">{{ $detail->menu_name }}</span></td>
                            <td class="text-end font-monospace">Rp {{ $formatAngka($detail->price) }}</td>
                            <td class="text-center font-monospace">{{ $formatAngka($detail->quantity) }}</td>
                            <td class="text-end font-monospace">Rp {{ $formatAngka($detail->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>

                {{-- table-group-divider memberi garis tebal pemisah antara rincian dan rangkuman --}}
                <tfoot class="table-group-divider">
                    {{-- colspan 3 = label melebar menutupi tiga kolom pertama, angkanya jatuh di kolom Subtotal --}}
                    <tr>
                        <td colspan="3" class="text-end">Subtotal</td>
                        <td class="text-end font-monospace">Rp {{ $formatAngka($transaction->subtotal) }}</td>
                    </tr>
                    {{-- persen ditulis tetap, sesuai tarif di controller (SERVICE_RATE dan TAX_RATE); angkanya dari data tersimpan --}}
                    <tr>
                        <td colspan="3" class="text-end">Service (5%)</td>
                        <td class="text-end font-monospace">Rp {{ $formatAngka($transaction->service_charge) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end">Pajak (10%)</td>
                        <td class="text-end font-monospace">Rp {{ $formatAngka($transaction->tax) }}</td>
                    </tr>
                    <tr class="fw-bold fs-5">
                        <td colspan="3" class="text-end">Total</td>
                        <td class="text-end font-monospace">Rp {{ $formatAngka($transaction->total) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end text-secondary">Metode Pembayaran</td>
                        <td class="text-end font-monospace">{{ $transaction->payment_method }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Buat Pesanan')

@section('content')
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Pesanan</div>
        <h1 class="fw-bold">Buat Pesanan</h1>
    </div>

    <div class="col-lg-8">
        {{-- pesanan ditolak karena stok kurang: satu baris per bahan --}}
        @if ($errors->has('stock'))
            <div class="alert alert-danger border-2 rounded-3">
                <div class="fw-semibold mb-1">Pesanan ditolak, stok bahan tidak cukup:</div>
                <ul class="mb-0">
                    @foreach ($errors->get('stock') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- tidak ada menu yang bisa dipesan: form tidak ditampilkan --}}
        @if ($menus->isEmpty())
            <div class="text-secondary mb-3">Belum ada menu aktif yang bisa dipesan.</div>
            <a href="{{ route('kasir.transaction') }}" class="btn btn-outline-dark border-2 rounded-3">Kembali</a>
        @else
            <form action="{{ route('kasir.transaction.store') }}" method="POST">
                @csrf

                {{-- nomor meja: dropdown 1-10 --}}
                <div class="mb-4">
                    <label for="table_number" class="form-label font-monospace fw-semibold small">Nomor Meja</label>
                    <select name="table_number" id="table_number"
                        class="form-select form-select-lg border-2 border-dark rounded-3 @error('table_number') is-invalid @enderror"
                        required>
                        {{-- disabled + selected: kasir harus memilih sendiri, tidak ada meja yang terpilih otomatis --}}
                        <option value="" disabled @selected(!old('table_number'))>Pilih Meja</option>
                        @foreach (range(1, 10) as $nomorMeja)
                            <option value="{{ $nomorMeja }}" @selected(old('table_number') == $nomorMeja)>Meja {{ $nomorMeja }}
                            </option>
                        @endforeach
                    </select>
                    @error('table_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                {{-- menu yang dipesan --}}
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label font-monospace fw-semibold small mb-0">Menu yang Dipesan</label>
                    <button type="button" id="btn-tambah-menu" class="btn btn-outline-dark border-2 rounded-3 small">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Menu
                    </button>
                </div>

                {{-- error umum, misalnya belum ada menu atau ada menu yang tidak boleh dipesan --}}
                @error('menus')
                    <div class="text-danger small font-monospace mb-2">{{ $message }}</div>
                @enderror

                {{-- daftar baris: dari old() jika validasi gagal, kalau tidak satu baris kosong --}}
                <div id="daftar-menu">
                    @forelse (old('menus', []) as $key => $row)
                        @include('kasir.transaction._menu_row', [
                            'key' => $key,
                            'selectedId' => $row['menu_id'] ?? null,
                            'quantity' => $row['quantity'] ?? null,
                        ])
                    @empty
                        @include('kasir.transaction._menu_row', ['key' => 0])
                    @endforelse
                </div>

                {{-- cetakan baris baru: tidak tampil, hanya disalin JS saat Tambah Menu diklik --}}
                <template id="template-menu">
                    @include('kasir.transaction._menu_row', ['key' => '__KEY__'])
                </template>
                {{-- metode pembayaran --}}
                <div class="mt-4 mb-4">
                    <label for="payment_method" class="form-label font-monospace fw-semibold small">Metode
                        Pembayaran</label>
                    <select name="payment_method" id="payment_method"
                        class="form-select form-select-lg border-2 border-dark rounded-3 @error('payment_method') is-invalid @enderror"
                        required>
                        <option value="Tunai" @selected(old('payment_method', 'Tunai') === 'Tunai')>Tunai</option>
                        <option value="Qris" @selected(old('payment_method') === 'Qris')>Qris</option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ringkasan biaya: hanya tampilan yang diisi JS; angka yang tersimpan dihitung ulang di controller --}}
                <div class="border border-2 border-dark rounded-4 p-3 mb-4">
                    <div class="font-monospace text-uppercase text-secondary small mb-2">Ringkasan Biaya</div>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span id="ringkasan-subtotal" class="font-monospace">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Service</span>
                        <span id="ringkasan-service" class="font-monospace">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Pajak</span>
                        <span id="ringkasan-pajak" class="font-monospace">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top border-dark mt-2 pt-2 fw-bold">
                        <span>Total</span>
                        <span id="ringkasan-total" class="font-monospace">Rp 0</span>
                    </div>
                </div>

                {{-- Batal hanya link kembali, tidak mengirim apa pun --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kasir.transaction') }}" class="btn btn-outline-dark border-2 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Pesanan</button>
                </div>
            </form>
        @endif
    </div>
@endsection

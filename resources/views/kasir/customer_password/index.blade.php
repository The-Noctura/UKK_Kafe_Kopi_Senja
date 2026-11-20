@extends('layouts.dashboard')

@section('title', 'Reset Password Pelanggan')

@section('content')
    <div class="pb-3 mb-4 border-bottom border-dark">
        <div class="font-monospace text-uppercase text-secondary small">Data Pelanggan</div>
        <h1 class="fw-bold">Reset Password Pelanggan</h1>
    </div>

    <div class="col-lg-6">
        {{-- pencarian: form GET, jadi nomor masuk ke URL (?nomor=...) dan tidak perlu @csrf --}}
        <form action="{{ route('kasir.customer_password') }}" method="GET" class="mb-4">
            <label for="nomor" class="form-label font-monospace fw-semibold small">Nomor Telepon Pelanggan</label>
            <div class="d-flex gap-2">
                <input type="text" name="nomor" id="nomor" value="{{ $nomor }}"
                    class="form-control form-control-lg border-2 border-dark rounded-3" placeholder="Contoh: 081234567890"
                    required>
                <button type="submit" class="btn btn-dark rounded-3 font-monospace text-uppercase small">Cari</button>
            </div>
        </form>
        {{-- $nomor kosong = kasir belum mencari, jadi tidak ada yang ditampilkan di bawah pencarian --}}
        @if ($nomor !== '')
            @if ($pelanggan === null)
                <div class="text-secondary">Pelanggan dengan nomor ini tidak ditemukan.</div>
            @else
                {{-- kartu data pelanggan: hanya nama dan nomor, supaya kasir yakin tidak salah orang --}}
                <div class="border border-2 border-dark rounded-4 p-3 mb-4">
                    <div class="font-monospace text-uppercase text-secondary small">Pelanggan</div>
                    <div class="fs-5 fw-semibold">{{ $pelanggan->username }}</div>
                    <div class="font-monospace">{{ $pelanggan->nomor_telepon }}</div>
                </div>

                <form action="{{ route('kasir.customer_password.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    {{-- nomor dikirim ulang supaya server mencari pelanggannya lagi, bukan percaya id dari halaman --}}
                    <input type="hidden" name="nomor_telepon" value="{{ $pelanggan->nomor_telepon }}">
                    @error('nomor_telepon')
                        <div class="text-danger small font-monospace mb-2">{{ $message }}</div>
                    @enderror

                    <div class="mb-3">
                        <label for="password" class="form-label font-monospace fw-semibold small">Password Baru</label>
                        <input type="password" name="password" id="password"
                            class="form-control border-2 border-dark rounded-3 @error('password') is-invalid @enderror"
                            required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label font-monospace fw-semibold small">Ulangi
                            Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control border-2 border-dark rounded-3" required>
                    </div>

                    {{-- Batal hanya link kembali ke pencarian kosong, tidak mengirim apa pun --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kasir.customer_password') }}"
                            class="btn btn-outline-dark border-2 rounded-3">Batal</a>
                        <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Reset Password</button>
                    </div>
                </form>
            @endif
        @endif
    </div>
@endsection

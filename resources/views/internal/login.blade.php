@extends('layouts.auth')

@section('title', 'Login - Kafe Kopi Senja')

@section('content')
    <div class="card border border-2 border-dark rounded-4">
        <div class="card-body p-4 p-sm-5">

            {{-- badge --}}
            <div class="text-center mb-3">
                <span
                    class="badge rounded-pill bg-white text-dark border border-dark font-monospace fw-normal text-uppercase px-3 py-2">
                    {{-- nanti ganti icon --}}
                    <i class="bi bi-cup-hot-fill me-1">Sistem Manajemen Kafe</i>
                </span>
            </div>

            {{-- judul --}}
            <h1 class="h2 fw-bolder text-uppercase text-center mb-3">Kedai Kopi Senja</h1>

            {{-- Garis pendek --}}
            <div class="row g-0 justify-content-center mb-4">
                <div class="col-1">
                    <hr class="m-0 boder-2 border-dark opacity-100">
                </div>
            </div>

            <h2 class="h5-fw-semibold text-center">Selamat Datang Kembali</h2>
            <p class="text-secondary small text-center mb-4">
                Silahkan masuk untuk melanjutkan aktivitas Anda.
            </p>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                {{-- username --}}
                <div class="mb-3">
                    <label for="username" class="form-label font-monospace fw-semibold small">Username</label>
                    <input type="text" id="usernme" name="username" placeholder="Masukan username Anda"
                        autocomplete="username" required autofocus
                        class="form-control form-control-lg border-2 border-dark rounded-3 @error('username')
                      is invalid
                    @enderror"
                        value="{{ old('username') }}">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- password --}}
                <div class="mb-4">
                    <label for="password" class="form-label font-monospace fw-semibold small">Password</label>
                    <div class="position-relative">
                        <input type="password" id="password" name="password"
                            class="form-control form-control-lg border-2 border-dark rounded-3 pe-5"
                            placeholder="Masukkan kata sandi Anda" autocomplete="current-password" required>
                        <button type="button" data-toggle-password="password"
                            class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1">
                            <i class="bi bi-eye"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark btn-lg w-100 fw-semibold rounded-3">
                    Masuk <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/script.js')
@endpush

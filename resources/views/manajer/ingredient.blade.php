@extends('layouts.dashboard')

@section('title', 'Bahan')

@section('content')
    {{-- header halaman: judul + 2 tombol --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-6">Bahan</h1>

        <div class="d-flex gap-2">
            {{-- tombol sinkronisasi api dalam bentuk form post karena memicu aksi bukan sekedar pindah halaman --}}
            <form action="{{ route('manajer.dashboard.sync') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-dark border-2 rounded-3">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
            </form>

            <button type="button" class="btn btn-dark rounded-3 font-monospace text-uppercase small" data-bs-toggle="modal"
                data-bs-target="#modalTambahBahan">
                <i class="bi bi-plus-lg me-1"></i>Tambah Bahan
            </button>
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
                        <span class="font-monoscpace text-uppercse small">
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
    <div class="rounded-3 border overflow-hidden">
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
                        $menipis = $ingredient->stock < $ingredient->min_stock;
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
                                    <i class="bi i-circle-fill small me-1"></i>Menipis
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
                        <td class="text-end font-monospaace text-secondary">
                            {{ $ingredient->minQty }} {{ $ingredient->unit }}
                        </td>

                        {{-- harga per satuan --}}
                        <td class="text-end font-monospace">
                            <span class="fw-bold">Rp {{ number_format($ingredient->current_price, 0, ',', '.') }}</span>
                            <span class="text-secondary small">{{ $ingredient->unit }}</span>
                        </td>

                        {{-- tanggal update --}}
                        <td class="font-monopsace small text-secondary">
                            {{ $ingredient->updated_at->translatedFormat('d M Y, H:i') }}
                        </td>

                        {{-- tombol Aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                {{-- tombol edit trigger modal --}}
                                <button type="button"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase"
                                    data-bs-toggle="modal" data-bs-target="#modalEditBahan"
                                    data-action="{{ route('manajer.ingredient.update', $ingredient) }}"
                                    data-id="{{ $ingredient->id }}"
                                    data-ingredient_name="{{ $ingredient->ingredient_name }}"
                                    data-unit="{{ $ingredient->unit }}" data-min_stock="{{ $ingredient->min_stock }}"
                                    data-current_price="{{ $ingredient->current_price }}">Edit</button>

                                {{-- nonaktif menggunakan form karena mengubah data --}}
                                <form action="#" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-3 font-monospace text-uppercase">Nonaktif</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- pagination --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify content-end">
        {{ $ingredientPaginate->links('pagination::bootstrap-5') }}
    </div>

    {{-- modal untuk form tambah bahan --}}
    <div class="modal fade" id="modalTambahBahan" @if ($errors->tambahBahan->any()) data-auto-show @endif>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border border-2 border-dark rounded-4">
                <form action="{{ route('manajer.ingredient.store') }}" method="POST">
                    @csrf

                    {{-- body header --}}
                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                        <div>
                            <div class="font-monospace text-uppercase text-secondary small">Data Bahan</div>
                            <h5 class="modal-title fw-bold">Tambah Bahan</h5>
                        </div>
                        {{-- button X --}}
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    {{-- body form --}}
                    <div class="modal-body px-4">
                        <hr class="border-dark opacity-100 mt-0 mb-4">

                        {{-- Nama bahan --}}
                        <div class="mb-3">
                            <label for="nama" class="form-label font-monospace fw-semibold small">Nama Bahan</label>
                            <input type="text" id="nama" name="ingredient_name"
                                value="{{ $errors->tambahBahan->any() ? old('ingredient_name') : '' }}"
                                class="form-control form-control-lg border-2 border-dark rounded-3 @error('ingredient_name', 'tambahBahan')
                                  is-invalid
                                @enderror"
                                placeholder="Contoh : Fresh Milk Pasteurasi" required>
                            @error('ingredient_name', 'tambahBahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Satuan --}}
                        <div class="mb-3">
                            <label for="unit" class="form-label font-monospace fw-semibold small">Satuan</label>
                            <select name="unit" id="unit"
                                class="form-select form-select lg border-2 border-dark rounded-3 @error('unit', 'tambahBahan')
                                  is-invalid
                                @enderror"
                                required>
                                <option value="" disabled
                                    {{ $errors->tambahBahan->any() && old('unit') ? '' : 'selected' }}>Pilihan</option>
                                @foreach (['g', 'ml', 'pcs'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ $errors->tambahBahan->any() && old('unit') === $unit ? 'selected' : '' }}>
                                        {{ $unit }}</option>
                                @endforeach
                            </select>
                            @error('unit', 'tambahBahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- stok minimum --}}
                        <div class="mb-3">
                            <label for="min_stock" class="form-label font-monospace fw-semibold small">Stok
                                Minimum</label>
                            <input type="number" id="min_stock" name="min_stock"
                                value="{{ $errors->tambahBahan->any() ? old('min_stock') : '' }}" min="0"
                                step="0.01"
                                class="form-control form-control-lg border-2 border-dark rounded-3 @error('min_stock', 'tambahBahan') is-invalid @enderror"
                                placeholder="Contoh: 1000" required>
                            @error('min_stock', 'tambahBahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- harga : opsional --}}
                        <div class="mb-3">
                            <label for="current_price" class="form-label font-monospace fw-semibold small">
                                Harga per satuan <span class="fw-normal text-secondary">(opsional)</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span
                                    class="input-group-text border-2 border-dark rounded-start-3 font-monospace">Rp</span>
                                <input type="number" id="current_price" name="current_price"
                                    value="{{ $errors->tambahBahan->any() ? old('harga') : '' }}" min="0"
                                    step="0.01"
                                    class="form-control border-2 border-dark rounded-end-3 @error('current_price', 'tambahBahan') is-invalid @enderror"
                                    placeholder="Contoh: 22">
                            </div>
                            @error('current_price', 'tambahBahan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-text">Stok awal tidak di isi di sini. Catat dari halaman stok</div>
                    </div>

                    {{-- body footer --}}
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-dark border-2 rounded-3"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Bahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- modal untuk form edit bahan --}}
    @php
        $editError = $errors->editBahan->any();
    @endphp
    <div class="modal fade" id="modalEditBahan" @if ($editError) data-auto-show @endif>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border border-2 border-dark rounded-4">
                <form action="{{ old('edit_id') ? route('manajer.ingredient.update', old('edit_id')) : '#' }}"
                    method="POST">
                    @csrf
                    @method('PUT')

                    {{-- menyimpan id bahan yang sedang di edit --}}
                    <input type="hidden" name="edit_id" value="{{ old('edit_id') }}">

                    {{-- body header --}}
                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                        <div>
                            <div class="font-monospace text-uppercase text-secondary small">Data Bahan</div>
                            <h5 class="modal-title fw-bold">Edit Bahan</h5>
                        </div>
                        {{-- button X --}}
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    {{-- body form --}}
                    <div class="modal-body px-4">
                        <hr class="border-dark opacity-100 mt-0 mb-4">

                        {{-- Nama bahan --}}
                        <div class="mb-3">
                            <label for="edit_nama" class="form-label font-monospace fw-semibold small">Nama Bahan</label>
                            <input type="text" id="edit_nama" name="ingredient_name"
                                value="{{ $editError ? old('ingredient_name') : '' }}"
                                class="form-control form-control-lg border-2 border-dark rounded-3 @error('ingredient_name', 'editBahan')
                                  is-invalid
                                @enderror"
                                required>
                            @error('ingredient_name', 'editBahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Satuan terkunci tapi tetap di tampilkan --}}
                        <div class="mb-3">
                            <label for="edit_unit" class="form-label font-monospace fw-semibold small">Satuan</label>
                            <input type="text" id="edit_unit" name="unit"
                                value="{{ $editError ? old('unit') : '' }}"
                                class="form-control border-2 border-dark rounded-3 bg-body-secondary" readonly>
                            <div class="form-text">Satuan tidak bisa diubah.</div>
                        </div>

                        {{-- stok minimum --}}
                        <div class="mb-3">
                            <label for="edit_min_stock" class="form-label font-monospace fw-semibold small">Stok
                                Minimum</label>
                            <input type="number" id="edit_min_stock" name="min_stock"
                                value="{{ $editError ? old('min_stock') : '' }}" min="0" step="0.01"
                                class="form-control form-control-lg border-2 border-dark rounded-3 @error('min_stock', 'editBahan') is-invalid @enderror"
                                required>
                            @error('min_stock', 'editBahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- harga : opsional --}}
                        <div class="mb-2">
                            <label for="edit_current_price" class="form-label font-monospace fw-semibold small">
                                Harga per satuan <span class="fw-normal text-secondary">(opsional)</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span
                                    class="input-group-text border-2 border-dark rounded-start-3 font-monospace">Rp</span>
                                <input type="number" id="edit_current_price" name="current_price"
                                    value="{{ $editError ? old('current_price') : '' }}" min="0" step="0.01"
                                    class="form-control border-2 border-dark rounded-end-3 @error('current_price', 'editBahan') is-invalid @enderror"
                                    placeholder="Contoh: 22">
                            </div>
                            @error('current_price', 'editBahan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- body footer --}}
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-dark border-2 rounded-3"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Bahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

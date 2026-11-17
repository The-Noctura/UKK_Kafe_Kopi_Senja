@extends('layouts.dashboard')

@section('title', 'Menu')

@section('content')
    {{-- header halaman: judul + 2 tombol --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-6">Menu</h1>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-dark rounded-3 font-monospace text-uppercase small" data-bs-toggle="modal"
                data-bs-target="#modalTambahMenu">
                <i class="bi bi-plus-lg me-1"></i>Tambah Menu
            </button>
        </div>
    </div>

    {{-- Kartu ringkasa / status box --}}

    <div class="row g-3 mb-4 flex-nowrap">
        {{-- total Menu --}}
        <div class="col">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Total Menu</span>
                    </div>
                    <span class="display-6 fw-bold font-monospace">{{ $totalMenu }}</span>
                    <span class="text-secondary ms-1">Menu Terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Status Aktif</span>
                    </div>
                    <span class="display-6 fw-bold font-monospace">{{ $totalMenuAktif }}</span>
                    <span class="text-secondary ms-1">Status Aktif</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Menu Tersedia</span>
                    </div>
                    <span class="display-6 fw-bold font-monospace">{{ $totalMenuTersedia }}</span>
                    <span class="text-secondary ms-1">Menu Tersedia</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border border-2 border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom p-1 mb-2">
                        <span class="font-monoscpace text-uppercse small">
                            <span class="d-inline-block bg-warning rounded-circle p-1 me-1"></span>Menu Tanpa Resep
                        </span>
                        <i class="bi bi-exclamation-triangle text-warning emphasis"></i>
                    </div>
                    <span class="display-6 fw-bold font-monospace text-warning emphasis">{{ $totalMenuTanpaResep }}
                    </span>
                    <span class="text-warning-emphasis ms-1">Perlu Konfigurasi Segera</span>
                </div>
            </div>
        </div>
    </div>

    {{-- table menu --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th class="text-center">Harga Menu</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Ketersediaan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($menuPaginate as $menu)
                    <tr>

                        {{-- nomor urut + menjaga tetap berlanjut antar halaman pagination --}}
                        <td class="font-monospace text-secondary">
                            {{ sprintf('%02d', $menuPaginate->firstItem() + $loop->index) }}
                        </td>

                        {{-- nama + badge --}}
                        <td>
                            <span class="fw-semibold">{{ $menu->menu_name }}</span>
                        </td>

                        {{-- harga per satuan --}}
                        <td class="text-end font-monospace">
                            <span class="fw-bold">Rp {{ number_format($menu->selling_price, 0, ',', '.') }}</span>
                            {{-- <span class="text-secondary small">{{ $menu->unit }}</span> --}}
                        </td>

                        {{-- kategori --}}
                        <td class="text-end">
                            <span class="font-monospace">{{ $menu->kategori }}</span>
                        </td>

                        {{-- status --}}
                        <td class="text-end">
                            <span
                                class="badge rounded-pill font-monospace {{ $menu->status === 'Aktif' ? 'bg-success' : ($menu->status === 'Nonaktif' ? 'bg-secondary' : 'bg-white text-dark border border-dark') }}">{{ $menu->status }}</span>
                        </td>

                        {{-- ketersediaan --}}
                        <td class="text-end">
                            <span
                                class="font-monospace {{ $menu->availability_status === 'Habis' ? 'rounded-3 bg-danger text-white px-2 py-1' : '' }}">{{ $menu->availability_status }}</span>
                        </td>

                        {{-- tombol Aksi --}}
                        <td>
                            <div class="d-flex justify-content-end gap-2">

                                {{-- tombol detail --}}
                                <button type="button"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase"
                                    data-bs-toggle="modal" data-bs-target="#modalDetailMenu" data-id="{{ $menu->id }}"
                                    data-menu_name="{{ $menu->menu_name }}" data-unit="{{ $menu->unit }}"
                                    data-min_stock="{{ $menu->min_stock }}"
                                    data-current_price="{{ $menu->current_price }}">Detail</button>
                                {{-- tombol edit trigger modal --}}
                                <button type="button"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase"
                                    data-bs-toggle="modal" data-bs-target="#modalEditMenu"
                                    data-action="{{ route('manajer.menu.update', $menu) }}" data-id="{{ $menu->id }}"
                                    data-ingredient_name="{{ $menu->menu_name }}" data-unit="{{ $menu->unit }}"
                                    data-min_stock="{{ $menu->min_stock }}"
                                    data-current_price="{{ $menu->current_price }}">Edit</button>

                                {{-- nonaktif --}}
                                <form method="POST" action="#">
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
        {{ $menuPaginate->links('pagination::bootstrap-5') }}
    </div>


    {{-- modal tambah menu --}}
    <div class="modal fade" id="modalTambahMenu" @if ($errors->tambahMenu->any()) data-auto-show @endif>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border border-2 border-dark rounded-4">
                <form action="{{ route('manajer.menu.store') }}" method="POST">
                    @csrf

                    {{-- body header --}}
                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                        <div>
                            <div class="font-monospace text-uppercase text-secondary small">Data Menu</div>
                            <h5 class="modal-title fw-bold">Tambah Menu</h5>
                        </div>
                        {{-- button X --}}
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    {{-- body form --}}
                    <div class="modal-body px-4">
                        <hr class="border-dark opacity-100 mt-0 mb-4">

                        {{-- Nama Menu --}}
                        <div class="mb-3">
                            <label for="nama" class="form-label font-monospace fw-semibold small">Nama Menu</label>
                            <input type="text" id="nama" name="menu_name"
                                value="{{ $errors->tambahMenu->any() ? old('menu_name') : '' }}"
                                class="form-control form-control-lg border-2 border-dark rounded-3 @error('menu_name', 'tambahMenu')
                                  is-invalid
                                @enderror"
                                placeholder="Contoh : Es Kopi Susu" required>
                            @error('menu_name', 'tambahMenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Resep --}}
                        <div class="mb-3">
                            <label for="unit" class="form-label font-monospace fw-semibold small">Resep
                                <span class="fw-normal text-secondary">(opsional)</span></label>
                            <select name="recipe_id" id="recipe_id"
                                class="form-select form-select lg border-2 border-dark rounded-3 @error('recipe_id', 'tambahMenu')
                                  is-invalid
                                @enderror">
                                <option>Tanpa Resep</option>

                                @foreach ($recipes as $recipe)
                                    <option value="{{ $recipe->id }}"
                                        {{ $errors->tambahMenu->any() && old('recipe_id') === $recipe_id ? 'selected' : '' }}>
                                        {{ $recipe->recipe_name }}</option>
                                @endforeach
                            </select>
                            @error('recipe', 'tambahMenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- kategori --}}
                        <div class="mb-3">
                            <label for="kategori" class="form-label font-monospace fw-semibold small">Satuan</label>
                            <select name="kategori" id="kategori"
                                class="form-select form-select lg border-2 border-dark rounded-3 @error('kategori', 'tambahMenu')
                                  is-invalid
                                @enderror"
                                required>
                                <option value="" disabled
                                    {{ $errors->tambahMenu->any() && old('kategori') ? '' : 'selected' }}>Pilihan</option>
                                @foreach (['Makanan', 'Minuman'] as $kategori)
                                    <option value="{{ $kategori }}"
                                        {{ $errors->tambahMenu->any() && old('kategori') === $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori', 'tambahMenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- harga jual --}}
                        <div class="mb-3">
                            <label for="selling_price" class="form-label font-monospace fw-semibold small">
                                Harga Jual</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span
                                    class="input-group-text border-2 border-dark rounded-start-3 font-monospace">Rp</span>
                                <input type="number" id="selling_price" name="selling_price"
                                    value="{{ $errors->tambahMenu->any() ? old('selling_price') : '' }}" min="0"
                                    step="0.01"
                                    class="form-control border-2 border-dark rounded-end-3 @error('selling_price', 'tambahMenu') is-invalid @enderror"
                                    placeholder="Contoh: 80000">
                            </div>
                            @error('selling_price', 'tambahMenu')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- body footer --}}
                        <div class="modal-footer border-0 px-4 pb-4">
                            <button type="button" class="btn btn-outline-dark border-2 rounded-3"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Menu</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Resep')

@section('content')
    {{-- header halaman --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-5">Resep</h1>

        <button type="button" class="btn btn-dark rounded-3 font-monospace text-uppercase small" data-bs-toggle="modal"
            data-bs-target="#modalTambahResep">
            <i class="bi bi-plus-lg me-1"></i>Tambah Resep
        </button>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Total Resep Aktif</span>
                        <span class="badge rounded-pill bg-dark font-monospace text-uppercase">Aktif</span>
                    </div>
                    <span class="display-6 fw-bold font-monospace">{{ $totalAktif }}</span>
                    <span class="text-secondary ms-1">Formulasi Aktif</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Resep --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Nama Resep</th>
                    <th>Menu Terkait</th>
                    <th>Jumlah Bahan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recipes as $recipe)
                    @php
                        $aktif = $recipe->status === 'Aktif';
                    @endphp

                    <tr>
                        {{-- nomor urut resep yang akan berlanjut pada paginate --}}
                        <td class="font-monospace text-secondary">
                            {{ sprintf('%02d', $recipes->firstItem() + $loop->index) }}
                        </td>
                        {{-- nama resep --}}
                        <td class="fw-semibold">{{ $recipe->recipe_name }}</td>

                        {{-- menu yang terkait --}}
                        <td>{{ $recipe->menu->pluck('menu_name')->implode(', ') ?: '-' }}</td>

                        {{-- jumlah baha --}}
                        <td class="font-monospace small">{{ $recipe->recipe_details_count }} Bahan</td>

                        {{-- status --}}
                        <td class="text-center">
                            @if ($aktif)
                                <span
                                    class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success font-monospace">Aktif</span>
                            @else
                                <span class="badge rounded-pill bg-white text-dark border border-dark font-monospace">
                                    <i class="bi bi-circle small me-1"></i>
                                    Nonaktif</span>
                            @endif
                        </td>

                        {{-- aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                {{-- detail --}}
                                <button type="button" data-id="{{ $recipe->id }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Detail</button>

                                {{-- edit --}}
                                <button type="button" data-id="{{ $recipe->id }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Edit</button>

                                {{-- nonaktifkan --}}
                                <form action="#" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-3 font-monospace text-uppercase">Nonaktifkan</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada resep</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
            {{ $recipes->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- modal untuk form create resep --}}
    <div class="modal fade" id="modalTambahResep" @if ($errors->tambahResep->any()) data-auto-show @endif>
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border border-2 border-dark rounded-4">
                <form action="#" method="POST">
                    @csrf

                    {{-- header form --}}
                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                        <div>
                            <div class="font-monospace text-uppercase text-secondary small">Data Resep</div>
                            <h5 class="modal-title fw-bold">Tambah Resep</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    {{-- bory form --}}
                    <div class="modal-body px-4">
                        <hr class="border-dark opacity-100 mt-0 mb-4">

                        {{-- nama resep --}}
                        <div class="mb-4">
                            <label for="recipe_name" class="form-label font-monospace fw-semibold small">Nama Resep</label>
                            <input type="text" name="recipe_name" id="recipe_name"
                                value="{{ $errors->tambahResep->any() ? old('recipe_name') : '' }}"
                                class="form-control form-control-lg border-2 border-dark rounded-3 @error('recipe_name', 'tambahResep')
                                  is-invalid
                                @enderror"
                                placeholder="Contoh: Matcha Latte" required>
                            @error('recipe_name', 'tambahResep')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- section bahan --}}
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <label class="form-label font-monospace fw-semibold small mb-0">Bahan-Bahan</label>
                                <button type="button" class="btn btn-outline-dark border-2 rounded-3 small"
                                    id="btnTambahBahan">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Bahan</button>
                            </div>

                            {{-- dropdown pilih bahan --}}
                            <div class="border border-2 border-dark rounded-3 p-3 mb-3 d-none" id="panelPilihBahan">
                                <div class="row g-2 align-items-center">
                                    <div class="col">
                                        <label for="selectBahan" class="form-label font-monospace fw-semibold small">Pilih
                                            Bahan</label>
                                        <select id="selectBahan" class="form-select border-2 border-dark rounded-3">
                                            <option value="" disabled selected>Pilih Bahan</option>
                                            @foreach ($ingredients as $ingredient)
                                                <option value="{{ $ingredient->id }}" data-unit="{{ $ingredient->unit }}"
                                                    data-name="{{ $ingredient->ingredient_name }}">
                                                    {{ $ingredient->ingredient_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-auto" style="min-width: 160px">
                                        <label for="inputTakaran"
                                            class="form-label font-monospace fw-semibold small">Takaran</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control border-2 border-dark rounded-start-3"
                                                id="inputTakaran" min="0.01" step="0.01" placeholder="0">
                                            <span class="input-group-text border-2 border-dark rounded-end-3 font-monospace"
                                                id="labelSatuan">-</span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-dark rounded-3 fw-semibold"
                                            id="btnKonfirmasiBahan">Tambah</button>
                                    </div>
                                </div>
                            </div>

                            {{-- errro bahan --}}
                            @error('ingredients', 'tambahResep')
                                <div class="text-danger small font-monospace mb-2">{{ $message }}</div>
                            @enderror

                            {{-- list bahan yang sudah ditambahkan --}}
                            <div id="listBahan">
                                {{-- Placeholder saat kosong --}}
                                <div class="text-center text-secondary font-monospace small py-3 border border-2 border-dark rounded-3"
                                    id="placeholderBahanKosong">
                                    Belum ada bahan ditambahkan
                                </div>
                                {{-- Baris bahan di-inject JS di sini --}}
                            </div>

                            {{-- Hidden inputs di-inject JS di sini --}}
                            <div id="hiddenInputs"></div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-dark border-2 rounded-3"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Resep</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

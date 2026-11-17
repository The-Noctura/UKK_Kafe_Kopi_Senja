@extends('layouts.dashboard')

@section('title', 'Resep')

@section('content')
    {{-- header halaman --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
        <h1 class="fw-bold mb-0">Resep</h1>

        <button type="button" class="btn btn-dark rounded-3 font-monospace text-uppaercase small">
            <i class="bi bi-plus-lg me-1"></i>Tambah Resep
        </button>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row mb-4">
        <div class="col-3">
            <div class="card border border-dark rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items center mb-3">
                        <span class="font-monospace text-uppercase text-secondary small">Total Resep Aktif</span>
                        <span class="badge rounded-pill bg-dark font-monospace text-uppercase">Aktif</span>
                    </div>
                    <span class="fs-1 fw-bold">{{ $totalAktif }}</span>
                    <span class="font-monospace text-secondary small ms-1">Formulasi Aktif</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Resep --}}
    <div class="border border-dark rounded-4 overflow-hidden">
        <table class="table align-middle mb-0">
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
                        <td class="tex-center">
                            @if ($aktif)
                                <span
                                    class="badge rounded-pill bg-success-suble text-success-emphasis border border-success font-monospace"><i
                                        class="bi bi-circle-fill small me-1"></i>Aktif</span>
                            @else
                                <span
                                    class="badge rounded-pill bg-secondary-suble text-secondary border border-secondary font-monospace"><i
                                        class="bi bi-circle small me-1"></i>
                                    Nonaktif</span>
                            @endif
                        </td>

                        {{-- aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                {{-- detail --}}
                                <button type="button" data-id="{{ $recipe->id }}"
                                    class="btn btn-sm btn-outline-dark rounded-2 monospace">Detail</button>

                                {{-- edit --}}
                                <button type="button" data-id="{{ $recipe->id }}"
                                    class="btn btn-sm btn-outline-dark rounded-2 font-monospace">Edit</button>

                                {{-- nonaktifkan --}}
                                <form action="#" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-2 font-monospace">Nonatkifkan</button>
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

        <div class="border-top border-dark px-3 py-2">
            {{ $recipes->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- modal untuk form create resep --}}
    <div class="modal fade" id="modadlTambahResep" @if ($errors->tambahResep->any()) data-auto-show @endif>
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
                            <label for="recipe_name" class="form-lavel font-monospace fw-semibold small">Namaa Resep</label>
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
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

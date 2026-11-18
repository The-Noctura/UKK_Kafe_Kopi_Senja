@extends('layouts.dashboard')

@section('title', 'Menu')

@section('content')
    {{-- header halaman: judul + 2 tombol --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-6">Menu</h1>

        <a href="{{ route('manajer.menu.create') }}" class="btn btn-dark rounded-3 font-monospace text-uppercase small">
            <i class="bi bi-plus-lg me-1"></i>Tambah Menu
        </a>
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
                        <span class="font-monospace text-uppercase small">
                            <span class="d-inline-block bg-warning rounded-circle p-1 me-1"></span>Menu Tanpa Resep
                        </span>
                        <i class="bi bi-exclamation-triangle text-warning emphasis"></i>
                    </div>
                    <span class="display-6 fw-bold font-monospace text-warning emphasis">{{ $totalMenuTanpaResep }}</span>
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
                    <th class="text-end">Harga Menu</th>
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
                        <td><span class="fw-semibold">{{ $menu->menu_name }}</span></td>
                        <td class="text-end font-monospace">
                            <span class="fw-bold">Rp {{ number_format($menu->selling_price, 0, ',', '.') }}</span>

                        </td>
                        <td class="text-center"><span class="font-monospace">{{ $menu->kategori }}</span></td>
                        <td class="text-center">
                            @if ($menu->status === 'Aktif')
                                <span
                                    class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success font-monospace">
                                    {{ $menu->status }}
                                </span>
                            @else
                                <span class="badge rounded-pill bg-white text-dark border border-dark font-monospace">
                                    {{ $menu->status }} </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <span
                                class="font-monospace {{ $menu->availability_status === 'Habis' ? 'rounded-3 bg-danger text-white px-2 py-1' : '' }}">{{ $menu->availability_status }}</span>
                        </td>

                        {{-- tombol Aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('manajer.menu.show', $menu) }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Detail</a>

                                {{-- tombol edit trigger --}}
                                <a href="{{ route('manajer.menu.edit', $menu) }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Edit</a>

                                {{-- nonaktif --}}
                                <form method="POST" action="{{ route('manajer.menu.status', $menu) }}">
                                    @csrf
                                    @method('PATCH')
                                    {{-- tombol mengikuti status saat ini: aktif -> tawarkan Nonaktif, selain itu -> Aktifkan --}}
                                    @if ($menu->status === 'Aktif')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 font-monospace text-uppercase">Nonaktif</button>
                                    @else
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-success rounded-3 font-monospace text-uppercase">Aktifkan</button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- pagination --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
        {{ $menuPaginate->links('pagination::bootstrap-5') }}
    </div>



@endsection

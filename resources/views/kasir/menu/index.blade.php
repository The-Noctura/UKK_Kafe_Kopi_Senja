@extends('layouts.dashboard')

@section('title', 'Daftar Menu')

@section('content')
    {{-- header halaman: hanya judul, kasir tidak punya tombol aksi di sini --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-0">Daftar Menu</h1>
    </div>

    {{-- tabel menu: satu baris = satu menu, satu kolom = satu informasi --}}
    <div class="rounded-4 border overflow-hidden">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>Nama Menu</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Ketersediaan</th>
                </tr>
            </thead>

            <tbody>
                {{-- forelse = foreach yang punya cabang @empty untuk kondisi data kosong --}}
                @forelse ($menuAktif as $menu)
                    <tr>
                        <td><span class="fw-semibold">{{ $menu->menu_name }}</span></td>
                        <td class="text-center"><span class="font-monospace">{{ $menu->kategori }}</span></td>

                        {{-- number_format hanya mengatur tampilan angka, bukan menghitung apa pun --}}
                        <td class="text-end font-monospace">
                            <span class="fw-bold">Rp {{ number_format($menu->selling_price, 0, ',', '.') }}</span>
                        </td>

                        {{-- hijau = bisa ditawarkan ke pelanggan, merah = jangan ditawarkan --}}
                        <td class="text-center">
                            @if ($menu->availability_status === 'Tersedia')
                                <span
                                    class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success font-monospace">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge rounded-pill bg-danger text-white font-monospace">Habis</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    {{-- colspan 4 = sel ini melebar menutupi keempat kolom --}}
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">Belum ada menu aktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- pagination: sama dengan yang dipakai di halaman menu manajer --}}
    <div class="bg-body-secondary border border-top-0 border-dark px-3 py-2 d-flex justify-content-end">
        {{-- links() membuat tombol halaman otomatis dari data paginate di controller --}}
        {{ $menuAktif->links('pagination::bootstrap-5') }}
    </div>
@endsection

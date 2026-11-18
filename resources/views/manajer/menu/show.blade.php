@extends('layouts.dashboard')

@section('title', 'Detail Menu')

@section('content')
    {{-- HEADER: poin 1 (nama menu) dan 2 (nama resep) --}}
    <div class="d-flex justify-content-between align-items-start pb-3 mb-4 border-bottom border-dark">
        <div>
            <div class="font-monospace text-uppercase text-secondary small">Detail Menu</div>
            <h1 class="fw-bold mb-1">{{ $menu->menu_name }}</h1>
            <div class="font-monospace small">
                Resep: {{ $menu->recipe?->recipe_name ?? 'Tanpa Resep' }}
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('manajer.menu') }}"
                class="btn btn-outline-dark border-2 rounded-3 font-monospace text-uppercase small">Kembali</a>
            <a href="{{ route('manajer.menu.edit', $menu) }}"
                class="btn btn-dark rounded-3 font-monospace text-uppercase small">Edit</a>
        </div>
    </div>

    {{-- CONTENT: poin 3 (rincian resep) --}}
    <div class="rounded-4 border overflow-hidden mb-4">
        <table class="table table-bordered border-dark align-middle mb-0">
            <thead class="table-dark font-monospace text-uppercase small">
                <tr>
                    <th>#</th>
                    <th>Bahan</th>
                    <th class="text-end">Takaran</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-end">Harga/Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td class="font-monospace text-secondary">{{ sprintf('%02d', $loop->iteration) }}</td>
                        <td class="fw-semibold">{{ $row['name'] }}</td>
                        <td class="text-end font-monospace">
                            {{ rtrim(rtrim(number_format($row['amount'], 3, ',', '.'), '0'), ',') }}</td>
                        <td class="text-center font-monospace">{{ $row['unit'] }}</td>
                        <td class="text-end font-monospace">Rp {{ number_format($row['price'], 2, ',', '.') }}</td>
                        <td class="text-end font-monospace">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    {{-- menu tanpa resep --}}
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Menu ini belum punya resep.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- FOOTER: poin 4 (harga jual), 5 (HPP), 6 (margin) --}}
    <div class="row g-3">
        <div class="col">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Harga Jual</span>
                    </div>
                    <span class="display-6 fw-bold font-monospace">Rp
                        {{ number_format($menu->selling_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">HPP</span>
                    </div>
                    {{-- null = belum bisa dihitung, bukan nol --}}
                    <span
                        class="display-6 fw-bold font-monospace">{{ $hpp === null ? '-' : 'Rp ' . number_format($hpp, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border border-2 border-dark rounded-3 h-100">
                <div class="card-body p-2">
                    <div class="border-bottom pb-1 mb-2">
                        <span class="font-monospace text-uppercase small">Margin</span>
                    </div>
                    <span
                        class="display-6 fw-bold font-monospace">{{ $margin === null ? '-' : 'Rp ' . number_format($margin, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection

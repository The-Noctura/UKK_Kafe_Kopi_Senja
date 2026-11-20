{{-- Satu baris menu pesanan, dipakai untuk baris yang sudah ada dan untuk <template>.
     $key        : penanda unik baris, supaya name input antar baris tidak bentrok
     $selectedId : menu terpilih (kosong untuk baris baru)
     $quantity   : jumlah porsi (kosong untuk baris baru, nilai awalnya 1)
     $menus      : daftar menu untuk dropdown, diwarisi dari halaman induk --}}
@php
    $selectedId = $selectedId ?? null;
    $quantity = $quantity ?? 1;
@endphp

{{-- class baris-menu hanya penanda untuk JS saat menghapus baris dan menghitung ringkasan --}}
<div class="baris-menu border border-2 border-dark rounded-3 p-2 mb-2">
    <div class="row g-2 align-items-start">
        {{-- pilih menu --}}
        <div class="col">
            <select name="menus[{{ $key }}][menu_id]"
                class="form-select border-2 border-dark rounded-3 @error('menus.' . $key . '.menu_id') is-invalid @enderror"
                required>
                <option value="" disabled @selected(!$selectedId)>Pilih Menu</option>
                @foreach ($menus as $menu)
                    {{-- data-price dibaca JS untuk menghitung ringkasan; menu Habis hanya diberi tanda, tetap bisa dipilih --}}
                    <option value="{{ $menu->id }}" data-price="{{ (float) $menu->selling_price }}"
                        @selected($selectedId == $menu->id)>
                        {{ $menu->menu_name }} (Rp
                        {{ number_format($menu->selling_price, 0, ',', '.') }}){{ $menu->availability_status === 'Habis' ? ' - Habis' : '' }}
                    </option>
                @endforeach
            </select>
            @error('menus.' . $key . '.menu_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- jumlah porsi --}}
        <div class="col-4">
            <input type="number" name="menus[{{ $key }}][quantity]" value="{{ $quantity }}" min="1"
                step="1" placeholder="Jumlah"
                class="form-control border-2 border-dark rounded-3 @error('menus.' . $key . '.quantity') is-invalid @enderror"
                required>
            @error('menus.' . $key . '.quantity')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- hapus baris (ditangani JS) --}}
        <div class="col-auto">
            <button type="button" class="btn btn-outline-danger border-2 rounded-3 btn-hapus">Hapus</button>
        </div>
    </div>
</div>

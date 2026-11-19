{{-- Satu baris bahan stok masuk, dipakai untuk baris yang sudah ada dan untuk <template>.
     $key        : penanda unik baris, supaya name input antar baris tidak bentrok
     $selectedId : bahan terpilih (kosong untuk baris baru)
     $quantity   : jumlah masuk (kosong untuk baris baru)
     $ingredients: daftar bahan untuk dropdown, diwarisi dari halaman induk --}}
@php
    $selectedId = $selectedId ?? null;
    $quantity = $quantity ?? null;
@endphp

{{-- class baris-bahan hanya penanda untuk JS saat menghapus baris --}}
<div class="baris-bahan border border-2 border-dark rounded-3 p-2 mb-2">
    <div class="row g-2 align-items-start">
        {{-- pilih bahan --}}
        <div class="col">
            <select name="ingredients[{{ $key }}][ingredient_id]"
                class="form-select border-2 border-dark rounded-3 @error('ingredients.' . $key . '.ingredient_id') is-invalid @enderror"
                required>
                <option value="" disabled @selected(!$selectedId)>Pilih Bahan</option>
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}" @selected($selectedId == $ingredient->id)>
                        {{ $ingredient->ingredient_name }} ({{ $ingredient->unit }})
                    </option>
                @endforeach
            </select>
            @error('ingredients.' . $key . '.ingredient_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- jumlah masuk --}}
        <div class="col-4">
            <input type="number" name="ingredients[{{ $key }}][quantity]" value="{{ $quantity }}"
                min="0.01" step="0.01" placeholder="Jumlah"
                class="form-control border-2 border-dark rounded-3 @error('ingredients.' . $key . '.quantity') is-invalid @enderror"
                required>
            @error('ingredients.' . $key . '.quantity')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- hapus baris (ditangani JS) --}}
        <div class="col-auto">
            <button type="button" class="btn btn-outline-danger border-2 rounded-3 btn-hapus">Hapus</button>
        </div>
    </div>
</div>

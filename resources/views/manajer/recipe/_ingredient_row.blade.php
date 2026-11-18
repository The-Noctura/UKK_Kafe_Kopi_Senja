{{-- Satu baris bahan, dipakai untuk baris yang sudah ada dan untuk <template>.
     $key        : penanda unik baris, supaya name input antar baris tidak bentrok
     $selectedId : bahan terpilih (kosong untuk baris baru)
     $amount     : takaran (kosong untuk baris baru)
     $ingredients: daftar bahan untuk dropdown, diwarisi dari halaman induk --}}
@php
    $selectedId = $selectedId ?? null;
    $amount = $amount ?? null;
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

        {{-- takaran --}}
        <div class="col-4">
            <input type="number" name="ingredients[{{ $key }}][amount]" value="{{ $amount }}"
                min="0.01" step="0.01" placeholder="Takaran"
                class="form-control border-2 border-dark rounded-3 @error('ingredients.' . $key . '.amount') is-invalid @enderror"
                required>
            @error('ingredients.' . $key . '.amount')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- hapus baris (ditangani JS) --}}
        <div class="col-auto">
            <button type="button" class="btn btn-outline-danger border-2 rounded-3 btn-hapus">Hapus</button>
        </div>
    </div>
</div>

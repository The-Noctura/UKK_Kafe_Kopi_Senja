@extends('layouts.dashboard')

@section('title', 'Detail Resep')

@section('content')
    <div style="max-width: 760px">
        {{-- header: nama resep + tombol kembali & edit --}}
        <div class="d-flex justify-content-between align-items-end pb-3 mb-4 border-bottom border-dark">
            <div>
                <div class="font-monospace text-uppercase text-secondary small">Data Resep</div>
                <h1 class="fw-bold mb-0">{{ $recipe->recipe_name }}</h1>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('manajer.recipe') }}"
                    class="btn btn-outline-dark border-2 rounded-3 font-monospace text-uppercase small">Kembali</a>
                <a href="{{ route('manajer.recipe.edit', $recipe) }}"
                    class="btn btn-dark rounded-3 font-monospace text-uppercase small">Edit</a>
            </div>
        </div>

        {{-- tabel bahan --}}
        <div class="rounded-4 border border-dark overflow-hidden">
            <table class="table table-bordered border-dark align-middle mb-0">
                <thead class="table-dark font-monospace text-uppercase small">
                    <tr>
                        <th style="width: 56px">#</th>
                        <th>Bahan</th>
                        <th class="text-end">Takaran</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- diurutkan berdasarkan nama bahan --}}
                    @forelse ($recipe->recipeDetails->sortBy('ingredient.ingredient_name') as $detail)
                        <tr>
                            <td class="font-monospace text-secondary">{{ sprintf('%02d', $loop->iteration) }}</td>
                            <td class="fw-semibold">{{ $detail->ingredient->ingredient_name }}</td>
                            {{-- (float) membuang nol di belakang, mis. 5.000 menjadi 5 --}}
                            <td class="text-end font-monospace">
                                {{ (float) $detail->amount }} {{ $detail->ingredient->unit }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-secondary py-4">Belum ada bahan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- jumlah bahan --}}
            <div class="bg-body-secondary border-top border-dark px-3 py-2 font-monospace small">
                {{ $recipe->recipeDetails->count() }} Bahan
            </div>
        </div>
    </div>
@endsection

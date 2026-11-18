@extends('layouts.dashboard')

@section('title', 'Resep')

@section('content')
    {{-- header halaman --}}
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-dark">
        <h1 class="fw-bold mb-3">Resep</h1>

        <a href="{{ route('manajer.recipe.create') }}" class="btn btn-dark rounded-3 font-monospace text-uppercase small">
            <i class="bi bi-plus-lg me-1"></i>Tambah Resep
        </a>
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
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recipes as $recipe)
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



                        {{-- aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                {{-- detail --}}
                                <button type="button" data-id="{{ $recipe->id }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Detail</button>

                                {{-- edit --}}
                                <a href="{{ route('manajer.recipe.edit', $recipe) }}"
                                    class="btn btn-sm btn-outline-dark rounded-3 font-monospace text-uppercase">Edit</a>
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
@endsection

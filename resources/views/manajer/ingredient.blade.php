@extends('layouts.dashboard')

@section('title', 'Bahan')

@section('content')
    {{-- isi body nanti --}}
    <table>
        <thead>
            <tr>
                <th>Nama Bahan</th>
                <th>Stok</th>
                <th>Stok minimum</th>
                <th>Satuan</th>
                <th>Harga satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ingredients as $ingredient)
                <tr>
                    <td>{{ $ingredient->ingredient_name }}</td>
                    <td>{{ $ingredient->stock }}</td>
                    <td>{{ $ingredient->min_stock }}</td>
                    <td>{{ $ingredient->unit }}</td>
                    <td>{{ $ingredient->current_price }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

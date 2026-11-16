<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
{

  // menampilkan halaman bahan
  public function index()
  {
    // mengambil data untuk table yang dibataasi hanya 10 bahan perhalaman
    $ingredientPaginate = Ingredient::orderBy('ingredient_name')->latest()->paginate(10);

    // menghitung total bahan yang aktif dan menipis
    $totalAktif = Ingredient::whereColumn('stock', '>', 'min_stock')->count();
    $totalMenipis = Ingredient::whereColumn('stock', '<=', 'min_stock')->count();

    // mengirim data ke view
    return view('manajer.ingredient', compact('ingredientPaginate', 'totalAktif', 'totalMenipis'));
  }

  // menyimpan bahan baru
  public function store(Request $request)
  {
    // validasi
    $validated = $request->validateWithBag('tambahBahan', [
      'ingredient_name' => 'required|string|unique:ingredients,ingredient_name|max:100',
      'unit' => 'required|in:g,ml,pcs',
      'min_stock' => 'required|numeric|decimal:0,3|min:0',
      'current_price' => 'nullable|numeric|decimal:0,2|min:0'
    ]);

    // menulis ke database
    Ingredient::create($validated);

    // mengembalikan ke dashboard dan memberi success
    return redirect()->route('manajer.ingredient')->with('success', 'Bahan berhasil dibuat');
  }


  public function update(Request $request, Ingredient $ingredient)
  {
    $validated = $request->validateWithBag('editBahan', [
      'ingredient_name' => [
        'required',
        'string',
        'max:100',
        Rule::unique('ingredients', 'ingredient_name')->ignore($ingredient->id),
      ],
      'min_stock' => 'required|numeric|decimal:0,3|min:0',
      'current_price' => 'nullable|numeric|decimal:0,2|min:0'
    ]);


    $ingredient->update($validated);

    return redirect()->route('manajer.ingredient')->with('success', 'Bahan berhasil di update');
  }
}

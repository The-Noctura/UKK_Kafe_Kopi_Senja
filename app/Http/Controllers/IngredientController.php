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
    $ingredientPaginate = Ingredient::orderBy('ingredient_name')->latest()->paginate(10);

    $totalAktif = Ingredient::whereColumn('stock', '>', 'min_stock')->count();
    $totalMenipis = Ingredient::whereColumn('stock', '<=', 'min_stock')->count();

    return view('manajer.ingredient.index', compact('ingredientPaginate', 'totalAktif', 'totalMenipis'));
  }

  // halaman form tambah (form kosong)
  public function create()
  {
    return view('manajer.ingredient.create');
  }

  // menyimpan bahan baru
  public function store(Request $request)
  {
    // jika gagal, Laravel otomatis kembali ke halaman form + membawa error & old()
    $validated = $request->validate([
      'ingredient_name' => 'required|string|unique:ingredients,ingredient_name|max:100',
      'unit' => 'required|in:g,ml,pcs',
      'min_stock' => 'required|numeric|decimal:0,3|min:0',
      'current_price' => 'nullable|numeric|decimal:0,2|min:0',
    ]);

    Ingredient::create($validated);

    return redirect()->route('manajer.ingredient')->with('success', 'Bahan berhasil dibuat');
  }

  // halaman form edit (form terisi data bahan)
  // $ingredient diambil otomatis dari {ingredient} di URL (route model binding)
  public function edit(Ingredient $ingredient)
  {
    return view('manajer.ingredient.edit', compact('ingredient'));
  }

  // menyimpan perubahan bahan
  public function update(Request $request, Ingredient $ingredient)
  {
    // satuan tidak divalidasi karena memang tidak boleh diubah
    $validated = $request->validate([
      'ingredient_name' => [
        'required',
        'string',
        'max:100',
        // nama boleh sama dengan miliknya sendiri, tapi tidak dengan bahan lain
        Rule::unique('ingredients', 'ingredient_name')->ignore($ingredient->id),
      ],
      'min_stock' => 'required|numeric|decimal:0,3|min:0',
      'current_price' => 'nullable|numeric|decimal:0,2|min:0',
    ]);

    $ingredient->update($validated);

    return redirect()->route('manajer.ingredient')->with('success', 'Bahan berhasil di update');
  }
}

<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecipeController extends Controller
{
  public function index()
  {
    $recipes = Recipe::orderBy('recipe_name')->latest()->paginate(10);

    return view('manajer.recipe.index', compact('recipes'));
  }

  // halaman form tambah: kirim semua bahan untuk isi dropdown
  public function create()
  {
    $ingredients = Ingredient::orderBy('ingredient_name')->get();

    return view('manajer.recipe.create', compact('ingredients'));
  }

  // halaman detail resep: nama + daftar bahan dengan takarannya
  // $recipe diambil otomatis dari {recipe} di URL (route model binding)
  public function show(Recipe $recipe)
  {
    // muat detail beserta bahannya sekaligus, supaya tidak query berulang per baris
    $recipe->load('recipeDetails.ingredient');

    return view('manajer.recipe.show', compact('recipe'));
  }

  public function store(Request $request)
  {
    $validated = $request->validate(array_merge(
      ['recipe_name' => 'required|string|max:100|unique:recipes,recipe_name'],
      $this->ingredientRules()
    ), $this->messages());

    // transaksi: resep & detailnya tersimpan semua, atau batal semua
    DB::transaction(function () use ($validated) {
      $recipe = Recipe::create(['recipe_name' => $validated['recipe_name']]);

      // array_values membuang kunci unik baris, createMany butuh daftar biasa
      $recipe->recipeDetails()->createMany(array_values($validated['ingredients']));
    });

    return redirect()->route('manajer.recipe')->with('success', 'Resep berhasil dibuat');
  }

  // halaman form edit
  public function edit(Recipe $recipe)
  {
    $ingredients = Ingredient::orderBy('ingredient_name')->get();

    // baris awal dari database: satu baris form per detail resep
    $rowsFromDatabase = $recipe->recipeDetails->map(function ($recipeDetail) {
      return [
        'ingredient_id' => $recipeDetail->ingredient_id,
        'amount' => (float) $recipeDetail->amount,
      ];
    })->all();

    // old() dipakai jika validasi sebelumnya gagal, kalau tidak pakai data dari database
    $rows = old('ingredients', $rowsFromDatabase);

    return view('manajer.recipe.edit', compact('recipe', 'ingredients', 'rows'));
  }

  public function update(Request $request, Recipe $recipe)
  {
    $validated = $request->validate(array_merge(
      // nama boleh sama dengan miliknya sendiri, tapi tidak dengan resep lain
      ['recipe_name' => ['required', 'string', 'max:100', Rule::unique('recipes', 'recipe_name')->ignore($recipe->id)]],
      $this->ingredientRules()
    ), $this->messages());

    DB::transaction(function () use ($recipe, $validated) {
      $recipe->update(['recipe_name' => $validated['recipe_name']]);

      // hapus detail lama lalu isi ulang sesuai form, jadi baris yang dihapus otomatis hilang
      $recipe->recipeDetails()->delete();
      $recipe->recipeDetails()->createMany(array_values($validated['ingredients']));
    });

    return redirect()->route('manajer.recipe')->with('success', 'Resep berhasil diupdate');
  }

  // aturan untuk daftar bahan (sama untuk tambah & edit)
  private function ingredientRules(): array
  {
    return [
      'ingredients' => 'required|array|min:1',
      // distinct: bahan yang sama tidak boleh muncul di dua baris
      'ingredients.*.ingredient_id' => 'required|distinct|exists:ingredients,id',
      'ingredients.*.amount' => 'required|numeric|min:0.01',
    ];
  }

  private function messages(): array
  {
    return [
      'ingredients.required' => 'Tambahkan minimal satu bahan.',
      'ingredients.*.ingredient_id.required' => 'Pilih bahan.',
      'ingredients.*.ingredient_id.distinct' => 'Bahan ini sudah dipilih di baris lain.',
      'ingredients.*.amount.required' => 'Isi takaran.',
      'ingredients.*.amount.min' => 'Takaran minimal 0,01.',
    ];
  }
}

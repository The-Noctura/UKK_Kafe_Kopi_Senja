<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeDetail;
use Illuminate\Http\Request;

// use Illuminate\Http\Request;

class RecipeController extends Controller
{
  public function index()
  {
    $recipes = Recipe::orderBy('recipe_name')->latest()->paginate(10);


    $ingredients = Ingredient::select('id', 'ingredient_name', 'unit')
      ->orderBy('ingredient_name')
      ->get();

    return view('manajer.recipe', compact('recipes', 'ingredients'));
  }

  public function store(Request $request)
  {
    $validated = $request->validateWithBag('tambahResep', [
      'recipe_name'                => 'required|string|max:100|unique:recipes,recipe_name',
      'ingredients'                => 'required|array|min:1',
      'ingredients.*.ingredient_id' => 'required|exists:ingredients,id',
      'ingredients.*.amount'       => 'required|numeric|min:0.01',
    ]);

    $recipe = Recipe::create([
      'recipe_name' => $validated['recipe_name'],
    ]);

    foreach ($validated['ingredients'] as $item) {
      RecipeDetail::create([
        'recipe_id' => $recipe->id,
        'ingredient_id' => $item['ingredient_id'],
        'amount' => $item['amount']
      ]);
    }

    return back()->with('success', 'Recipe berhasil dibuat');
  }
}

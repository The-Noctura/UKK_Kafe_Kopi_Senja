<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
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

  public function store(Request $request) {}
}

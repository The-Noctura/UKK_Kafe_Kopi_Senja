<?php

namespace App\Http\Controllers;

use App\Models\Recipe;

// use Illuminate\Http\Request;

class RecipeController extends Controller
{
  public function index()
  {
    $recipes = Recipe::orderBy('recipe_name')->latest()->paginate(10);

    $totalAktif = Recipe::where('status', '=', 'aktif')->count();

    return view('manajer.recipe', compact('recipes', 'totalAktif'));
  }
}

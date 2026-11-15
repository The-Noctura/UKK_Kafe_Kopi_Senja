<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;

// use Illuminate\Http\Request;

class IngredientController extends Controller
{
  public function index()
  {

    // mengambil data untuk table yang dibataasi hanya 10 bahan perhalaman
    $ingredientPaginate = Ingredient::latest()->paginate(10);

    // menghitung total bahan yang aktif dan menipis
    $totalAktif = Ingredient::whereColumn('stock', '>', 'min_stock')->count();
    $totalMenipis = Ingredient::whereColumn('stock', '<=', 'min_stock')->count();

    // mengirim data ke view
    return view('manajer.ingredient', compact('ingredientPaginate', 'totalAktif', 'totalMenipis'));
  }
}

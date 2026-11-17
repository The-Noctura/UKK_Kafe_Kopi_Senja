<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Recipe;

class MenuController extends Controller
{
  public function index()
  {
    $menuPaginate = Menu::orderBy('menu_name')->latest()->paginate(10);

    $totalMenu = Menu::count();
    $totalMenuAktif = Menu::where('status', '=', 'Aktif')->count();
    $totalMenuTersedia = Menu::where('availability_status', '=', 'Tersedia')->count();
    $totalMenuTanpaResep = Menu::whereNull('recipe_id')->count();
    $recipes = Recipe::select('id', 'recipe_name')->orderBy('recipe_name')->get();

    return view('manajer.menu', compact('menuPaginate', 'totalMenu', 'totalMenuAktif', 'totalMenuTersedia', 'totalMenuTanpaResep', 'recipes'));
  }

  public function update()
  {
    return back();
  }

  public function store() {}
}

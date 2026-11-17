<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Http\Request;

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

  public function store(Request $request)
  {
    $validated = $request->validateWithBag('tambahMenu', [
      'menu_name' => 'required|string|unique:menus,menu_name|max:100',
      'recipe_id' => 'nullable|exists:recipes,id',
      'kategori' => 'required|in:Minuman, Makanan',
      'selling_price' => 'required|numeric|decimal:0,2|min:0'
    ]);

    Menu::create($validated);

    return redirect()->route('manajer.menu')->with('succes', 'Menu berhasil dibuat');
  }
}

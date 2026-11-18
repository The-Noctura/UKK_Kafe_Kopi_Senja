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

    return view('manajer.menu.index', compact('menuPaginate', 'totalMenu', 'totalMenuAktif', 'totalMenuTersedia', 'totalMenuTanpaResep', 'recipes'));
  }

  public function update()
  {
    return back();
  }

  public function create()
  {
    // hanya id + nama, karena view cuma butuh itu untuk dropdown
    $recipes = Recipe::select('id', 'recipe_name')->orderBy('recipe_name')->get();

    return view('manajer.menu.create', compact('recipes'));
  }

  public function store(Request $request)
  {
    // validate() biasa: kalau gagal otomatis kembali ke form dengan old() dan $errors
    $validated = $request->validate([
      'menu_name' => 'required|string|max:100|unique:menus,menu_name',
      'recipe_id' => 'nullable|exists:recipes,id',
      'kategori' => 'required|in:Minuman,Makanan', // tanpa spasi setelah koma
      'selling_price' => 'required|numeric|decimal:0,2|min:0',
    ]);

    if (empty($validated['recipe_id'])) {
      $validated['status'] = 'Nonaktif';
    }

    Menu::create($validated);

    return redirect()->route('manajer.menu')->with('success', 'Menu berhasil dibuat');
  }
}

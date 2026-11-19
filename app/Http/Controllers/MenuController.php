<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
  public function index()
  {
    $menuPaginate = Menu::orderBy('menu_name')->latest()->paginate(10);

    $totalMenu = Menu::count();
    $totalMenuAktif = Menu::where('status', '=', 'Aktif')->count();
    $totalMenuTersedia = Menu::where('availability_status', '=', 'Tersedia')->count();
    $totalMenuTanpaResep = Menu::whereNull('recipe_id')->count();

    return view('manajer.menu.index', compact('menuPaginate', 'totalMenu', 'totalMenuAktif', 'totalMenuTersedia', 'totalMenuTanpaResep'));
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

    // aturan status saat menu dibuat
    if (empty($validated['recipe_id'])) {
      // tanpa resep: belum bisa dijual
      $validated['status'] = 'Nonaktif';
    } else {
      // berresep: langsung aktif
      $validated['status'] = 'Aktif';
    }

    $validated['availability_status'] = $this->availabilityFor($validated['recipe_id'] ?? null);

    Menu::create($validated);

    return redirect()->route('manajer.menu')->with('success', 'Menu berhasil dibuat');
  }

  public function edit(Menu $menu)
  {
    $recipes = Recipe::select('id', 'recipe_name')->orderBy('recipe_name')->get();

    return view('manajer.menu.edit', compact('menu', 'recipes'));
  }

  public function update(Request $request, Menu $menu)
  {
    $validated = $request->validate([
      'menu_name' => ['required', 'string', 'max:100', Rule::unique('menus', 'menu_name')->ignore($menu->id)],
      'recipe_id' => 'nullable|exists:recipes,id',
      'kategori' => 'required|in:Minuman,Makanan',
      'selling_price' => 'required|numeric|decimal:0,2|min:0',
    ]);

    // resep dilepas lewat edit -> menu ikut dinonaktifkan, sama seperti saat dibuat
    if (empty($validated['recipe_id'])) {
      $validated['status'] = 'Nonaktif';
    }

    $validated['availability_status'] = $this->availabilityFor($validated['recipe_id'] ?? null);

    $menu->update($validated);

    return redirect()->route('manajer.menu')->with('success', 'Menu berhasil diperbarui');
  }

  public function show(Menu $menu)
  {
    // muat resep -> detail -> bahan sekaligus, supaya tidak query berulang per baris
    $menu->load('recipe.recipeDetails.ingredient');

    $rows = collect();
    $hpp = null;
    $margin = null;

    // HPP hanya bisa dihitung kalau menu punya resep
    if ($menu->recipe) {
      $rows = $menu->recipe->recipeDetails->map(function ($recipeDetail) {
        // bahan yang dipakai di baris resep ini
        $ingredient = $recipeDetail->ingredient;

        // takaran bahan untuk 1 porsi menu
        $takaran = (float) $recipeDetail->amount;

        // harga bahan per satuan dasar (per g, per ml, atau per pcs).
        // kolomnya decimal di database sehingga terbaca string, jadi diubah ke angka
        $harga = (float) $ingredient->current_price;

        return [
          'name' => $ingredient->ingredient_name,
          'amount' => $takaran,
          'unit' => $ingredient->unit,
          'price' => $harga,
          // subtotal = takaran x harga per satuan dasar
          'subtotal' => $takaran * $harga,
        ];
      });

      // HPP = jumlah semua subtotal
      $hpp = $rows->sum('subtotal');

      // margin = harga jual - HPP
      $margin = (float) $menu->selling_price - $hpp;
    }

    return view('manajer.menu.show', compact('menu', 'rows', 'hpp', 'margin'));
  }

  public function toggleStatus(Menu $menu)
  {
    $aktif = $menu->status === 'Aktif';

    // menu tanpa resep harus tetap Nonaktif (aturan yang sudah kita sepakati)
    if (! $aktif && $menu->recipe_id === null) {
      return back()->with('error', 'Menu tanpa resep tidak bisa diaktifkan.');
    }

    // dibalik dari kondisi sekarang: Aktif -> Nonaktif, selain itu -> Aktif
    $menu->update(['status' => $aktif ? 'Nonaktif' : 'Aktif']);

    return back()->with('success', 'Status menu berhasil diubah');
  }

  private function availabilityFor($recipeId): ?string
  {
    if (empty($recipeId)) {
      return null;
    }

    $recipe = Recipe::with('recipeDetails.ingredient')->find($recipeId);

    // every(): menu Tersedia hanya jika SEMUA bahan cukup untuk 1 porsi
    $cukup = $recipe->recipeDetails->every(function ($recipeDetail) {
      // stok bahan yang ada di gudang saat ini
      $stok = (float) $recipeDetail->ingredient->stock;

      // takaran bahan yang dibutuhkan untuk 1 porsi menu
      $takaran = (float) $recipeDetail->amount;

      // true = bahan ini cukup; false = kurang, dan every() langsung berhenti
      return $stok >= $takaran;
    });

    return $cukup ? 'Tersedia' : 'Habis';
  }
}

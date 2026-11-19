<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class KasirMenuController extends Controller
{
  // halaman daftar menu untuk kasir (hanya baca, tanpa resep/HPP/margin)
  public function index()
  {
    // hanya 4 kolom yang boleh dilihat kasir; kolom lain (recipe_id, dll) tidak diambil sama sekali
    $kolomUntukKasir = ['menu_name', 'kategori', 'selling_price', 'availability_status'];

    // kasir hanya perlu menu yang siap dijual, jadi menu Nonaktif tidak ikut diambil
    $menuAktif = Menu::where('status', 'Aktif')
      // urut abjad berdasarkan nama supaya mudah dicari
      ->orderBy('menu_name')
      // paginate = ambil 10 menu untuk halaman yang sedang dibuka (dibaca dari ?page=N di URL)
      // argumen kedua = daftar kolom, sama seperti sebelumnya: hanya kolom ini yang dikirim ke view
      ->paginate(10, $kolomUntukKasir);

    // relasi recipe tidak pernah dimuat, jadi data resep tidak pernah sampai ke halaman kasir
    return view('kasir.menu.index', ['menuAktif' => $menuAktif]);
  }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
  public function run(): void
  {
    $now = now();

    $menus = [
      ['Nasi Goreng Spesial',   25000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Mie Goreng Seafood',    28000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Ayam Bakar Madu',       32000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Ayam Geprek',           22000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Soto Ayam',             20000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Bakso Urat',            18000, 'Makanan', 'Aktif',    'Habis'],
      ['Sate Ayam 10 Tusuk',    30000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Gado-Gado',             17000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Rendang Sapi',          38000, 'Makanan', 'Aktif',    'Habis'],
      ['Nasi Uduk Komplit',     24000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Capcay Kuah',           23000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Ikan Bakar Dabu-Dabu',  35000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Es Teh Manis',           5000, 'Minuman', 'Aktif',    'Tersedia'],
      ['Es Jeruk',               8000, 'Minuman', 'Aktif',    'Tersedia'],
      ['Kopi Susu Gula Aren',   15000, 'Minuman', 'Aktif',    'Tersedia'],
      ['Jus Alpukat',           14000, 'Minuman', 'Aktif',    'Habis'],
      ['Pisang Goreng Keju',    12000, 'Makanan', 'Aktif',    'Tersedia'],
      ['Roti Bakar Coklat',     13000, 'Makanan', 'Nonakitf', 'Habis'],
      ['Kwetiau Siram',         27000, 'Makanan', 'Nonakitf', 'Habis'],
      ['Pempek Kapal Selam',    26000, 'Makanan', 'Nonakitf', 'Habis'],
    ];

    $rows = array_map(fn($m) => [
      'recipe_id'           => null,
      'menu_name'           => $m[0],
      'selling_price'       => $m[1],
      'kategori'            => $m[2],
      'status'              => $m[3],
      'availability_status' => $m[4],
      'created_at'          => $now,
      'updated_at'          => $now,
    ], $menus);

    DB::table('menus')->insert($rows);
  }
}

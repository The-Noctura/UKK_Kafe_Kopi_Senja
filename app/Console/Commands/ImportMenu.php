<?php

namespace App\Console\Commands;

// use Illuminate\Console\Attributes\Description;
// use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\RecipeDetail;
use Illuminate\Support\Facades\DB;

class ImportMenu extends Command
{
  // Dua argumen: file menu dan file resep. Path dihitung dari root proyek.
  protected $signature = 'import:menu {menuPath=database/data/menu.csv} {recipePath=database/data/resep.csv}';

  protected $description = 'Impor menu beserta resepnya dari CSV';

  // Typo dianggap sama dengan bahan yang ada jika bedanya paling banyak 1 huruf.
  // Dinaikkan ke 2 akan membuat "Susu oat" salah dicocokkan ke "Susu UHT".
  private const MAX_TYPO_DISTANCE = 1;

  public function handle()
  {
    $menuFilePath = base_path($this->argument('menuPath'));
    $recipeFilePath = base_path($this->argument('recipePath'));

    if (!file_exists($menuFilePath) || !file_exists($recipeFilePath)) {
      $this->error('File menu atau resep tidak ditemukan.');
      return self::FAILURE;
    }

    // Semua bahan dibaca sekali ke memori, dengan nama huruf kecil sebagai kunci.
    // Jadi pencarian bahan per baris resep tidak perlu query database lagi.
    $ingredientsByName = [];

    foreach (Ingredient::all() as $ingredient) {
      $lowerName = strtolower(trim($ingredient->ingredient_name));
      $ingredientsByName[$lowerName] = $ingredient;
    }

    $menuRows = $this->readCsv($menuFilePath);
    $recipeRows = $this->readCsv($recipeFilePath);

    // Kelompokkan baris resep per kode menu. Ini wajib karena baris resep
    // satu menu tidak selalu berdekatan (ada yang ditaruh di ujung file).
    $recipeRowsByMenuCode = [];

    foreach ($recipeRows as $index => $recipeRow) {
      $menuCode = trim($recipeRow['kode_menu']);

      // header = baris 1, jadi data pertama = baris 2 (sama dengan nomor di Excel)
      $recipeRow['line'] = $index + 2;

      $recipeRowsByMenuCode[$menuCode][] = $recipeRow;
    }

    $createdCount = 0; // menu yang berhasil dibuat
    $skippedCount = 0; // menu yang dilewati karena namanya sudah ada

    foreach ($menuRows as $menuRow) {
      $menuCode = trim($menuRow['kode']);
      $menuName = trim($menuRow['nama_menu']);

      // Nama menu jadi acuan, sama seperti aturan unique di form web
      if (Menu::where('menu_name', $menuName)->exists()) {
        $this->warn("Menu '$menuName' dilewati: sudah ada");
        $skippedCount++;
        continue;
      }

      // Baris resep milik menu ini (kosong jika tidak ada)
      $menuRecipeRows = $recipeRowsByMenuCode[$menuCode] ?? [];

      // Hanya baris yang bahannya ketemu yang masuk ke sini
      $recipeLines = [];

      foreach ($menuRecipeRows as $recipeRow) {
        $typedName = trim($recipeRow['nama_bahan']);
        $ingredient = $this->findIngredient($typedName, $ingredientsByName);

        // Bahan tidak terdaftar: baris dibuang, bahan baru tidak dibuat dari resep
        if ($ingredient === null) {
          $this->warn("Resep baris {$recipeRow['line']} ($menuName): bahan '$typedName' tidak terdaftar, dilewati");
          continue;
        }

        // Nama beda dengan nama di database berarti tadi dicocokkan lewat typo
        if (strtolower($typedName) !== strtolower($ingredient->ingredient_name)) {
          $this->line("Resep baris {$recipeRow['line']} ($menuName): '$typedName' dikoreksi menjadi '{$ingredient->ingredient_name}'");
        }

        $recipeLines[] = [
          'ingredient' => $ingredient,
          'amount' => $recipeRow['takaran'],
        ];
      }

      // Tiga tabel disimpan sekaligus (recipes, recipe_details, menus):
      // jika satu gagal, semuanya dibatalkan supaya tidak ada resep yatim.
      DB::transaction(function () use ($menuRow, $menuName, $recipeLines) {
        // Aturan awal: menu tanpa resep itu Nonaktif dan availability kosong
        $recipeId = null;
        $status = 'Nonaktif';
        $availability = null;

        // Resep hanya dibuat jika ada minimal satu bahan yang valid
        if (count($recipeLines) > 0) {
          // Nama resep = nama menu (resep.csv tidak punya nama resep)
          $recipe = Recipe::create(['recipe_name' => $menuName]);

          foreach ($recipeLines as $recipeLine) {
            RecipeDetail::create([
              'recipe_id' => $recipe->id,
              'ingredient_id' => $recipeLine['ingredient']->id,
              'amount' => $recipeLine['amount'],
            ]);
          }

          $recipeId = $recipe->id;
          $status = 'Aktif'; // menu berresep langsung aktif, sama seperti store di controller
          $availability = $this->availabilityFor($recipeLines);
        }

        Menu::create([
          'recipe_id' => $recipeId,
          'menu_name' => $menuName,
          'kategori' => trim($menuRow['kategori']),
          'selling_price' => $menuRow['harga_jual'],
          'status' => $status,
          'availability_status' => $availability,
        ]);
      });

      if (count($recipeLines) === 0) {
        $this->warn("Menu '$menuName' diimpor tanpa resep (tidak ada bahan valid)");
      }

      $createdCount++;
    }

    $this->info("Selesai: $createdCount menu ditambahkan, $skippedCount dilewati.");

    return self::SUCCESS;
  }

  // Membaca satu file CSV menjadi daftar baris bernama.
  // Contoh satu baris: ['kode' => 'MNU-001', 'nama_menu' => 'Espresso', ...]
  private function readCsv(string $filePath): array
  {
    $file = fopen($filePath, 'r');

    // Baris pertama adalah header, dipakai sebagai nama kunci
    $headers = fgetcsv($file);

    $rows = [];

    // fgetcsv mengembalikan false saat file habis
    while (($values = fgetcsv($file)) !== false) {
      $rows[] = array_combine($headers, $values);
    }

    fclose($file);

    return $rows;
  }

  // Mencari bahan berdasarkan nama yang diketik di resep.
  // Hasilnya objek Ingredient, atau null jika tidak ada yang cocok.
  private function findIngredient(string $typedName, array $ingredientsByName): ?Ingredient
  {
    // Huruf besar/kecil tidak dibedakan
    $searchName = strtolower($typedName);

    // Tahap 1: nama persis sama, tidak perlu menebak
    if (isset($ingredientsByName[$searchName])) {
      return $ingredientsByName[$searchName];
    }

    // Tahap 2: cari bahan yang ejaannya sangat mirip (typo).
    // levenshtein() menghitung berapa huruf yang harus diubah agar dua teks sama.
    $closeIngredients = [];

    foreach ($ingredientsByName as $knownName => $ingredient) {
      $distance = levenshtein($searchName, $knownName);

      if ($distance <= self::MAX_TYPO_DISTANCE) {
        $closeIngredients[] = $ingredient;
      }
    }

    // Dipakai hanya jika tepat satu kandidat. Kalau lebih (mis. "Gelas 1 oz" yang
    // mirip "Gelas 12 oz" dan "Gelas 16 oz"), kita tidak menebak dan baris dilewati.
    if (count($closeIngredients) === 1) {
      return $closeIngredients[0];
    }

    return null;
  }

  // Aturan yang sama dengan availabilityFor di MenuController:
  // menu Tersedia hanya jika SEMUA bahan cukup untuk 1 porsi.
  private function availabilityFor(array $recipeLines): string
  {
    $cukup = collect($recipeLines)->every(function ($recipeLine) {
      // stok bahan yang ada di gudang saat ini (hasil import:bahan)
      $stok = (float) $recipeLine['ingredient']->stock;

      // takaran bahan yang dibutuhkan untuk 1 porsi menu
      $takaran = (float) $recipeLine['amount'];

      // true = bahan ini cukup; false = kurang, dan every() langsung berhenti
      return $stok >= $takaran;
    });

    return $cukup ? 'Tersedia' : 'Habis';
  }
}

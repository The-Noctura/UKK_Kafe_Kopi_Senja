<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ingredient;

class ImportStok extends Command
{
  // Path dihitung dari root proyek. Kalau tidak diisi, dipakai file seed demo.
  protected $signature = 'import:stok {path=database/data/seed_stok_demo.csv}';

  protected $description = 'Timpa stok bahan yang sudah ada dari CSV (satuan disamakan ke g/ml/pcs)';

  // Aturan yang sama dengan ImportBahan: satuan di CSV => satuan di database + faktor pengali.
  private const UNIT_RULES = [
    'kg'    => ['unit' => 'g',   'factor' => 1000],
    'liter' => ['unit' => 'ml',  'factor' => 1000],
    'g'     => ['unit' => 'g',   'factor' => 1],
    'ml'    => ['unit' => 'ml',  'factor' => 1],
    'pcs'   => ['unit' => 'pcs', 'factor' => 1],
  ];

  public function handle()
  {
    $filePath = base_path($this->argument('path'));

    if (!file_exists($filePath)) {
      $this->error("File tidak ditemukan: $filePath");
      return self::FAILURE;
    }

    $file = fopen($filePath, 'r');

    // Baris pertama adalah header, dipakai sebagai nama kunci
    $headers = fgetcsv($file);

    $updatedCount = 0; // bahan yang stoknya berhasil diubah
    $skippedCount = 0; // baris yang dilewati

    // Header = baris 1, jadi data pertama = baris 2 (sama dengan nomor di Excel)
    $lineNumber = 1;

    while (($values = fgetcsv($file)) !== false) {
      $lineNumber++;

      $row = array_combine($headers, $values);

      $ingredientName = trim($row['nama_bahan']);
      $csvUnit = strtolower(trim($row['satuan']));

      // 1. Cari bahan yang sudah ada. Huruf besar/kecil tidak dibedakan,
      //    dan bahan baru tidak dibuat di sini (itu tugas import:bahan).
      $ingredient = Ingredient::whereRaw('LOWER(ingredient_name) = ?', [strtolower($ingredientName)])->first();

      if ($ingredient === null) {
        $this->warn("Baris $lineNumber dilewati: bahan '$ingredientName' tidak terdaftar");
        $skippedCount++;
        continue;
      }

      // 2. Satuan di CSV harus ada di tabel aturan, tidak ditebak
      if (!isset(self::UNIT_RULES[$csvUnit])) {
        $this->warn("Baris $lineNumber dilewati: satuan '$csvUnit' tidak dikenal");
        $skippedCount++;
        continue;
      }

      $rule = self::UNIT_RULES[$csvUnit];

      // 3. Satuan hasil konversi harus sama dengan satuan bahan di database.
      //    Contoh yang ditolak: "Susu UHT" (ml) diisi dengan satuan kg.
      if ($rule['unit'] !== $ingredient->unit) {
        $this->warn("Baris $lineNumber dilewati: '$ingredientName' berstatuan {$ingredient->unit}, tapi CSV memakai $csvUnit");
        $skippedCount++;
        continue;
      }

      // 4. Konversi ke satuan dasar: 0.3 liter menjadi 300 ml.
      //    round(..., 3) mengikuti kolom stock yang decimal(12,3).
      //    Catatan: jumlah yang bukan angka membuat PHP berhenti dengan error (sama seperti ImportBahan).
      $newStock = round($row['jumlah'] * $rule['factor'], 3);

      // Stok lama disimpan dulu supaya bisa ditampilkan sebelum ditimpa
      $oldStock = (float) $ingredient->stock;

      $ingredient->update(['stock' => $newStock]);

      $this->line("Baris $lineNumber: {$ingredient->ingredient_name} stok $oldStock menjadi $newStock {$ingredient->unit}");
      $updatedCount++;
    }

    fclose($file);

    $this->info("Selesai: $updatedCount bahan diperbarui, $skippedCount dilewati.");

    return self::SUCCESS;
  }
}

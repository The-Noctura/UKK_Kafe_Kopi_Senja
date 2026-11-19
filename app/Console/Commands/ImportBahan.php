<?php

namespace App\Console\Commands;

// use Illuminate\Console\Attributes\Description;
// use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Ingredient;


class ImportBahan extends Command
{
  // Nama command + argumen path. Kalau path tidak diisi, dipakai lokasi default.
  // Path dihitung dari root proyek.
  protected $signature = 'import:bahan {path=database/data/bahan.csv}';

  protected $description = 'Impor bahan dari CSV dan samakan satuannya ke g/ml/pcs';

  // Tabel aturan penyamaan: satuan di CSV => satuan di database + faktor pengali.
  private const UNIT_RULES = [
    'kg'    => ['unit' => 'g',   'factor' => 1000],
    'liter' => ['unit' => 'ml',  'factor' => 1000],
    'g'     => ['unit' => 'g',   'factor' => 1],
    'ml'    => ['unit' => 'ml',  'factor' => 1],
    'pcs'   => ['unit' => 'pcs', 'factor' => 1],
  ];

  public function handle()
  {
    // Lokasi file CSV, dihitung dari root proyek
    $filePath = base_path($this->argument('path'));

    if (!file_exists($filePath)) {
      $this->error("File tidak ditemukan: $filePath");
      return self::FAILURE; // command berakhir dengan status gagal
    }

    $file = fopen($filePath, 'r');

    // Baris pertama adalah header (kode, nama_bahan, dst.).
    // Dipakai sebagai nama kunci supaya tiap baris bisa dibaca lewat nama kolom.
    $headers = fgetcsv($file);

    $createdCount = 0; // jumlah bahan yang berhasil ditambahkan
    $skippedCount = 0; // jumlah baris yang dilewati

    // Header = baris 1, jadi baris data pertama = baris 2 (sama dengan nomor di Excel)
    $lineNumber = 1;

    // fgetcsv mengembalikan false saat file habis, saat itu loop berhenti
    while (($values = fgetcsv($file)) !== false) {
      $lineNumber++;

      // Gabungkan header dan nilai menjadi satu baris bernama,
      // contoh: ['nama_bahan' => 'Susu UHT', 'satuan' => 'liter', ...]
      $row = array_combine($headers, $values);

      // Rapikan baris dan samakan satuannya (null = satuan tidak dikenal)
      $ingredientData = $this->normalizeRow($row);

      if ($ingredientData === null) {
        $this->warn("Baris $lineNumber dilewati: satuan '{$row['satuan']}' tidak dikenal");
        $skippedCount++;
        continue; // lanjut ke baris berikutnya
      }

      // Nama bahan adalah acuan: tidak boleh ada dua bahan dengan nama sama
      $ingredientName = $ingredientData['ingredient_name'];
      $alreadyExists = Ingredient::where('ingredient_name', $ingredientName)->exists();

      if ($alreadyExists) {
        $this->warn("Baris $lineNumber dilewati: bahan '$ingredientName' sudah ada");
        $skippedCount++;
        continue;
      }

      // Bahan baru, simpan ke database
      Ingredient::create($ingredientData);
      $createdCount++;
    }

    fclose($file);

    $this->info("Selesai: $createdCount bahan ditambahkan, $skippedCount dilewati.");

    return self::SUCCESS;
  }

  // Satu-satunya tempat aturan penyamaan. Masuk: satu baris CSV mentah.
  // Keluar: data siap simpan, atau null kalau satuannya tidak dikenal.
  private function normalizeRow(array $row): ?array
  {
    // 'Kg', ' KG ', 'kg' semuanya disamakan menjadi 'kg'
    $csvUnit = strtolower(trim($row['satuan']));

    // Satuan tidak ada di tabel aturan: tidak ditebak, baris dilewati
    if (!isset(self::UNIT_RULES[$csvUnit])) {
      return null;
    }

    $rule = self::UNIT_RULES[$csvUnit];

    // Faktor dipakai dua kali (stok dan harga), jadi diambil sekali di sini
    $factor = $rule['factor'];

    // Catatan: stok/harga yang bukan angka akan membuat PHP berhenti dengan error,
    // jadi tidak ada data rusak yang tersimpan diam-diam.
    return [
      'ingredient_name' => trim($row['nama_bahan']),

      // Stok ikut dikali: 5 kg menjadi 5000 g
      'stock' => $row['stok_awal'] * $factor,

      'unit' => $rule['unit'],

      // Harga justru dibagi: Rp 180.000 per kg menjadi Rp 180 per g
      'current_price' => $row['harga_per_satuan'] / $factor,

      // Harga baru masuk sekarang, jadi tanggal pembaruannya sekarang
      'price_updated_at' => now(),
    ];
  }
}

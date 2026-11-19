<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class ApiController extends Controller
{
  // sinkronisasi harga bahan dari API supplier (dipicu manajer lewat tombol di halaman bahan)
  public function sync()
  {
    // alamat lengkap endpoint; url dasarnya diambil dari config (isinya dari .env)
    $supplierUrl = config('services.supplier_api.url_supplier') . '/harga-bahan';

    // satu pesan untuk semua jenis kegagalan, dipakai di dua tempat di bawah
    $failedMessage = 'API tidak bisa dihubungi, harga bahan tidak ada yang berubah.';

    // LANGKAH 1: panggil API. Hanya bagian ini yang dibungkus try,
    // supaya error database tidak salah dilaporkan sebagai "API tidak bisa dihubungi"
    try {
      $response = Http::withHeaders([
        // kunci dikirim lewat header, dibaca dari config (bukan ditulis di kode)
        'X-API-Key' => config('services.supplier_api.key_supplier'),
        'Accept' => 'application/json',
      ])
        ->timeout(10) // tunggu maksimal 10 detik
        ->get($supplierUrl)
        ->throw(); // status 400/401/500 dijadikan exception supaya tertangkap catch
    } catch (ConnectionException | RequestException $exception) {
      // ConnectionException = timeout / tidak terhubung; RequestException = status error (401, 400, dst)
      // detail teknis hanya dicatat di log, manajer cukup lihat pesan sederhana
      Log::error('Sinkronisasi harga gagal: ' . $exception->getMessage());

      return redirect()->route('manajer.ingredient')->with('error', $failedMessage);
    }

    // LANGKAH 2: ambil isi JSON, lalu cek strukturnya sebelum dipakai
    $supplierItems = $response->json('data');
    $supplierDate = $response->json('diperbarui');

    // data harus berupa array, dan tanggal harus berupa teks yang bisa dibaca sebagai tanggal
    if (!is_array($supplierItems) || !is_string($supplierDate) || strtotime($supplierDate) === false) {
      Log::error('Sinkronisasi harga gagal: struktur JSON dari supplier tidak sesuai');

      return redirect()->route('manajer.ingredient')->with('error', $failedMessage);
    }

    // tanggal "diperbarui" dari supplier, disimpan ke price_updated_at (jam otomatis 00:00)
    $priceUpdatedAt = Carbon::parse($supplierDate);

    // penghitung untuk laporan di pesan akhir
    $updatedCount = 0;
    $unchangedCount = 0;
    $notMatchedCount = 0;

    // LANGKAH 3: periksa bahan dari supplier satu per satu
    foreach ($supplierItems as $supplierItem) {
      // item dianggap lengkap jika nama & satuan berupa teks dan harga berupa angka
      $isComplete = isset($supplierItem['nama'], $supplierItem['satuan_dasar'], $supplierItem['harga_per_satuan'])
        && is_string($supplierItem['nama'])
        && is_string($supplierItem['satuan_dasar'])
        && is_numeric($supplierItem['harga_per_satuan']);

      // item yang rusak diperlakukan sama seperti "tidak cocok": dilewati
      if (!$isComplete) {
        $notMatchedCount++;
        continue;
      }

      // nama dirapikan: spasi di tepi dibuang dan jadi huruf kecil
      $supplierName = mb_strtolower(trim($supplierItem['nama']));

      // satuan dari supplier (g / ml / pcs), persis sama dengan kolom unit
      $supplierUnit = $supplierItem['satuan_dasar'];

      // dibulatkan 2 desimal supaya setara dengan kolom current_price (decimal 14,2)
      $supplierPrice = round((float) $supplierItem['harga_per_satuan'], 2);

      // cari bahan lokal dengan nama (sudah dirapikan) dan satuan yang sama
      // LOWER(TRIM(...)) merapikan nama di database dengan cara yang sama
      $ingredient = Ingredient::whereRaw('LOWER(TRIM(ingredient_name)) = ?', [$supplierName])
        ->where('unit', $supplierUnit)
        ->first();

      // tidak ada yang cocok: lewati
      if ($ingredient === null) {
        $notMatchedCount++;
        continue;
      }

      // harga yang sekarang tersimpan di database (bisa NULL jika belum pernah diisi)
      $currentPrice = $ingredient->current_price;

      // dianggap berubah jika harga lokal masih kosong atau nilainya berbeda dengan supplier
      $priceChanged = $currentPrice === null || round((float) $currentPrice, 2) !== $supplierPrice;

      // harga sama: tidak melakukan apa-apa (price_updated_at juga tidak disentuh)
      if (!$priceChanged) {
        $unchangedCount++;
        continue;
      }

      // harga berbeda: simpan harga baru dan tanggal pembaruannya
      // diisi satu per satu lalu save(), bukan update([...]), supaya tidak bergantung pada $fillable di model
      $ingredient->current_price = $supplierPrice;
      $ingredient->price_updated_at = $priceUpdatedAt;
      $ingredient->save();

      $updatedCount++;
    }

    // LANGKAH 4: kembali ke halaman bahan dengan ringkasan hasil
    return redirect()->route('manajer.ingredient')->with(
      'success',
      "Sinkronisasi selesai: {$updatedCount} harga diperbarui, {$unchangedCount} tidak berubah, {$notMatchedCount} tidak cocok."
    );
  }
}

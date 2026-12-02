<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\StockInLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
  // daftar stok masuk, terbaru di atas
  public function index()
  {
    // id jadi pembeda kalau ada dua catatan di tanggal yang sama
    $stockInLogs = StockInLog::orderByDesc('stock_date_in')->orderByDesc('id')->paginate(10);

    return view('manajer.stock.index', compact('stockInLogs'));
  }

  // halaman form catat: kirim semua bahan untuk isi dropdown
  public function create()
  {
    $ingredients = Ingredient::orderBy('ingredient_name')->get();

    return view('manajer.stock.create', compact('ingredients'));
  }

  // halaman detail: tanggal + daftar bahan yang masuk
  // $stockInLog diambil otomatis dari {stockInLog} di URL (route model binding)
  public function show(StockInLog $stockInLog)
  {
    // muat detail beserta bahannya sekaligus, supaya tidak query berulang per baris
    $stockInLog->load('stockDetail.ingredient');

    return view('manajer.stock.show', compact('stockInLog'));
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'stock_date_in' => 'required|date',
      'ingredients' => 'required|array|min:1',
      // distinct: bahan yang sama tidak boleh muncul di dua baris
      'ingredients.*.ingredient_id' => 'required|distinct|exists:ingredients,id',
      'ingredients.*.quantity' => 'required|numeric|min:0.01',
    ], $this->messages());

    // transaksi: log, detail, dan penambahan stok tersimpan semua, atau batal semua
    DB::transaction(function () use ($validated) {
      // 1. catat kejadian stok masuk (satu tanggal)
      $stockInLog = StockInLog::create(['stock_date_in' => $validated['stock_date_in']]);

      // 2. catat bahan-bahannya; array_values membuang kunci unik baris
      $stockInLog->stockDetail()->createMany(array_values($validated['ingredients']));

      // 3. tambahkan jumlah masuk ke stok tiap bahan
      foreach ($validated['ingredients'] as $row) {
        // increment dihitung langsung di database (stock = stock + jumlah),
        // jadi aman walau stok berubah di waktu yang bersamaan
        Ingredient::whereKey($row['ingredient_id'])->increment('stock', $row['quantity']);
      }

      // 4. stok sudah naik, jadi menu yang tadinya Habis mungkin kini Tersedia
      // pluck: ambil hanya id bahan dari tiap baris form
      $daftarIdBahan = collect($validated['ingredients'])->pluck('ingredient_id');
      Menu::hitungUlangKetersediaan($daftarIdBahan);
    });

    return redirect()->route('manajer.stock')->with('success', 'Stok masuk berhasil dicatat');
  }

  private function messages(): array
  {
    return [
      'stock_date_in.required' => 'Isi tanggal stok masuk.',
      'stock_date_in.date' => 'Format tanggal tidak valid.',
      'ingredients.required' => 'Tambahkan minimal satu bahan.',
      'ingredients.*.ingredient_id.required' => 'Pilih bahan.',
      'ingredients.*.ingredient_id.distinct' => 'Bahan ini sudah dipilih di baris lain.',
      'ingredients.*.quantity.required' => 'Isi jumlah.',
      'ingredients.*.quantity.min' => 'Jumlah minimal 0,01.',
    ];
  }
}

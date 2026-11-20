<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
  // halaman laporan: penjualan per menu (filter tanggal) dan bahan menipis
  public function index(Request $request)
  {
    // tanggal dari URL (?dari=2026-11-01&sampai=2026-11-20); null kalau tidak ada
    $dariDariUrl = $request->query('dari');
    $sampaiDariUrl = $request->query('sampai');

    // is_string dicek dulu karena ?dari[]=x membuat nilainya array
    $dariValid = is_string($dariDariUrl) && Carbon::hasFormat($dariDariUrl, 'Y-m-d');
    $sampaiValid = is_string($sampaiDariUrl) && Carbon::hasFormat($sampaiDariUrl, 'Y-m-d');

    // tidak valid: pakai tanggal 1 bulan ini sampai hari ini
    $tanggalDari = $dariValid ? $dariDariUrl : now()->startOfMonth()->toDateString();
    $tanggalSampai = $sampaiValid ? $sampaiDariUrl : today()->toDateString();

    // tabel 1: penjualan per menu
    $penjualanPerMenu = TransactionDetail::query()
      // status dan tanggal ada di tabel transactions
      ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
      // nama menu diambil dari menus, supaya satu menu = satu baris
      ->join('menus', 'menus.id', '=', 'transaction_details.menu_id')
      // hanya pesanan Selesai yang dihitung sebagai penjualan
      ->where('transactions.status', 'Selesai')
      // whereDate: jam diabaikan, jadi seluruh hari "sampai" ikut terhitung
      ->whereDate('transactions.transaction_date', '>=', $tanggalDari)
      ->whereDate('transactions.transaction_date', '<=', $tanggalSampai)
      // satu baris hasil per menu
      ->groupBy('menus.id', 'menus.menu_name')
      ->select('menus.menu_name as nama_menu')
      // pendapatan = jumlah subtotal (harga jual x jumlah, tanpa service dan pajak)
      ->selectRaw('SUM(transaction_details.subtotal) as pendapatan')
      // margin = pendapatan - total HPP (hpp per porsi x jumlah porsi).
      // bahan tanpa harga dihitung 0, jadi margin bisa lebih tinggi dari sebenarnya
      ->selectRaw('SUM(transaction_details.subtotal) - SUM(transaction_details.hpp * transaction_details.quantity) as margin')
      // pendapatan terbesar di atas; nama menu menjaga urutan tetap stabil antar halaman
      ->orderByDesc('pendapatan')
      ->orderBy('menus.menu_name')
      // parameter halaman dibedakan dari tabel bahan supaya tidak saling menggeser
      ->paginate(5, ['*'], 'halaman_penjualan')
      ->withQueryString();

    // tabel 2: bahan menipis (stok <= stok minimum).
    // whereColumn membandingkan dua kolom di baris yang sama
    $bahanMenipis = Ingredient::whereColumn('stock', '<=', 'min_stock')
      ->orderBy('ingredient_name')
      ->paginate(5, ['ingredient_name', 'stock', 'min_stock', 'unit'], 'halaman_bahan')
      ->withQueryString();

    return view('manajer.report', [
      'penjualanPerMenu' => $penjualanPerMenu,
      'bahanMenipis' => $bahanMenipis,
      // dikirim lagi supaya input tanggal di form terisi nilai yang sedang dipakai
      'tanggalDari' => $tanggalDari,
      'tanggalSampai' => $tanggalSampai,
    ]);
  }
}

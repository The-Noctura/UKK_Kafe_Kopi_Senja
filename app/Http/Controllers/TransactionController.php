<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransactionController extends Controller
{
  // halaman daftar pesanan: menampilkan pesanan pada satu tanggal (nilai awal hari ini)
  public function index(Request $request)
  {
    // tanggal dari URL (?tanggal=2026-11-19); kalau tidak ada, hasilnya string kosong
    $tanggalDariUrl = $request->query('tanggal', '');

    // hanya format Y-m-d yang diterima, yaitu format kiriman input type="date"
    $formatValid = Carbon::hasFormat($tanggalDariUrl, 'Y-m-d');

    // tanggal valid dipakai apa adanya, selain itu jatuh ke hari ini
    $tanggalDipilih = $formatValid ? $tanggalDariUrl : today()->toDateString();

    // whereDate membandingkan bagian tanggalnya saja, jamnya diabaikan
    $pesanan = Transaction::whereDate('transaction_date', $tanggalDipilih)
      // pesanan terbaru di atas, jadi pesanan yang baru dibuat langsung terlihat
      ->latest('transaction_date')
      // 10 per halaman; withQueryString membawa ?tanggal= ke halaman berikutnya
      ->paginate(10)
      ->withQueryString();

    return view('kasir.transaction.index', [
      'pesanan' => $pesanan,
      'tanggalDipilih' => $tanggalDipilih,
    ]);
  }
}

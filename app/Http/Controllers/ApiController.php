<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class ApiController extends Controller
{
  public function sync()
  {

    $apiBaseUrl = config('services.supplier_api.url_supplier');
    $apiKey = config('services.supplier_api.key_supplier');


    // validasi sederhana dan catch akan menangkap error (domain salah, internet terputus, atau timeout) lalu menyimpan ke variabel $exception
    try {
      // kirim get ke api dengan timeout agar berhenti jika 10 detik tidak menerima respon
      $apiResponse = Http::timeout(10)
        ->withToken($apiKey)
        ->get($apiBaseUrl . '/harga-bahan');
    } catch (ConnectionException $connectionError) {
      Log::error('Gagal terhubung ke API: ' . $connectionError->getMessage());

      return back()->with('error', 'Tidak bisa terhubung ke API');
    }

    if ($apiResponse->failed()) {
      dd($apiResponse->status(), $apiResponse->body());
      // return back()->with('error', 'API gagal, kode: ' . $apiResponse->status());
    }

    $apiData = $apiResponse->json();

    return back()->with('success', 'Proses sync harga supplier selesai');
  }
}

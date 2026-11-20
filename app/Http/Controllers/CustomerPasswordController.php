<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerPasswordController extends Controller
{
  // nilai kolom role untuk akun pelanggan; ubah di sini kalau di database berbeda
  private const ROLE_PELANGGAN = 'pelanggan';

  // halaman reset password: kolom pencarian, dan form password baru kalau pelanggan ditemukan
  public function index(Request $request)
  {
    // nomor dari URL (?nomor=...); string kosong berarti kasir belum mencari
    $nomor = trim((string) $request->query('nomor', ''));

    // belum mencari = tidak ada pelanggan; sudah mencari = cari di database (bisa null kalau tidak ketemu)
    $pelanggan = $nomor === '' ? null : $this->cariPelanggan($nomor);

    return view('kasir.customer_password.index', compact('nomor', 'pelanggan'));
  }

  // simpan password baru dan wajibkan pelanggan menggantinya saat login berikutnya
  public function update(Request $request)
  {
    $dataValid = $request->validate([
      'nomor_telepon' => 'required|string',
      // confirmed: harus sama dengan isi kolom password_confirmation
      'password' => 'required|string|min:8|confirmed',
    ], $this->messages());

    // pelanggan dicari ulang di server, bukan dipercaya dari halaman, dengan filter role yang sama
    $pelanggan = $this->cariPelanggan($dataValid['nomor_telepon']);

    if ($pelanggan === null) {
      return redirect()->route('kasir.customer_password')->with('error', 'Pelanggan tidak ditemukan.');
    }

    $pelanggan->update([
      // di-hash otomatis oleh cast 'hashed' di model User, jadi tidak perlu Hash::make
      'password' => $dataValid['password'],
      // pelanggan akan diarahkan ke halaman ganti password saat login berikutnya
      'must_change_password' => true,
    ]);

    return redirect()->route('kasir.customer_password')
      ->with('success', 'Password pelanggan direset. Pelanggan wajib menggantinya saat login berikutnya.');
  }

  // cari pelanggan berdasarkan nomor. role difilter supaya akun manajer/kasir tidak bisa direset lewat sini,
  // dan nomor dicocokkan persis (bukan sebagian) supaya daftar pelanggan tidak bisa ditelusuri
  private function cariPelanggan(string $nomor): ?User
  {
    return User::where('role', self::ROLE_PELANGGAN)
      ->where('nomor_telepon', $nomor)
      ->first();
  }

  private function messages(): array
  {
    return [
      'nomor_telepon.required' => 'Nomor pelanggan tidak terkirim. Cari ulang pelanggannya.',
      'password.required' => 'Isi password baru.',
      'password.min' => 'Password minimal 8 karakter.',
      'password.confirmed' => 'Konfirmasi password tidak sama.',
    ];
  }
}

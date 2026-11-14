<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  // menampilkan halaman login
  public function create()
  {
    return view('internal.login');
  }

  // memproses login
  public function login(Request $request)
  {
    // melakukan validasi terhadap hasil input user
    $credentials = $request->validate([
      'username' => 'string|required',
      'password' => 'string|required'
    ]);

    // mencocokan username dan password hasil input user dengan yang ada di database
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
      $request->session()->regenerate();

      return $this->redirectByRole(Auth::user());
    }

    return back()->withErrors(['username' => 'username atau password salah'])->onlyInput('username');
  }

  // untuk logout
  public function destroy(Request $request): RedirectResponse
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
  }

  // untuk memindahkan user berdasarkan role
  private function redirectByRole($user)
  {
    return match ($user->role) {
      'manajer' => redirect()->route('manajer.dashboard'),
      'kasir' => redirect()->route('kasir.dashboard')
    };
  }

  // untuk ganti password sendiri
  public function gantiPasswordSendiri(Request $request): RedirectResponse
  {
    // 1. melakukan validasi terhadap hasil input user
    $validated = $request->validate([
      'current_password' => 'required|string|current_password',
      'password' => 'required|string|different:current_password|min:8'
    ]);

    // 2. menyimpan password yang sudah lolos validasi
    $request->user()->update([
      'password' => $validated['password'],
    ]);

    // 3. mempertahankan login
    $request->session()->regenerate();

    return $this->redirectByRole(Auth::user());
  }
}

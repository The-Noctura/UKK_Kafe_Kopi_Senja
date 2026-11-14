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

  public function destroy(Request $request): RedirectResponse
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
  }

  private function redirectByRole($user)
  {
    return match ($user->role) {
      'manajer' => redirect()->route('manajer.dashboard'),
      'kasir' => redirect()->route('kasir.dashboard')
    };
  }
}

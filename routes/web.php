<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\KasirMenuController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerPasswordController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::post('/ganti_password', [AuthController::class, 'gantiPasswordSendiri'])->middleware(['auth', 'throttle:6,1'])->name('gantipassword.update');

Route::middleware('guest')->group(function () {
  Route::get('/login', [AuthController::class, 'create'])->name('login');
  Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware(['auth', 'role:manajer'])->prefix('manajer')->group(function () {
  Route::get('/dashboard', fn() => view('manajer.dashboard'))->name('manajer.dashboard');

  // bahan
  Route::get('/bahan', [IngredientController::class, 'index'])->name('manajer.ingredient');
  Route::get('/bahan/tambah', [IngredientController::class, 'create'])->name('manajer.ingredient.create');
  Route::post('/bahan', [IngredientController::class, 'store'])->name('manajer.ingredient.store');
  Route::get('/bahan/{ingredient}/edit', [IngredientController::class, 'edit'])->name('manajer.ingredient.edit');
  Route::put('/bahan/{ingredient}', [IngredientController::class, 'update'])->name('manajer.ingredient.update');
  Route::post('/sync', [ApiController::class, 'sync'])->name('manajer.ingredient.sync');

  // resep
  Route::get('/resep', [RecipeController::class, 'index'])->name('manajer.recipe');
  Route::get('/resep/tambah', [RecipeController::class, 'create'])->name('manajer.recipe.create');
  Route::post('/resep', [RecipeController::class, 'store'])->name('manajer.recipe.store');
  Route::get('/resep/{recipe}', [RecipeController::class, 'show'])->name('manajer.recipe.show');
  Route::get('/resep/{recipe}/edit', [RecipeController::class, 'edit'])->name('manajer.recipe.edit');
  Route::put('/resep/{recipe}', [RecipeController::class, 'update'])->name('manajer.recipe.update');

  // menu
  Route::get('/menu', [MenuController::class, 'index'])->name('manajer.menu');
  Route::get('/menu/tambah', [MenuController::class, 'create'])->name('manajer.menu.create');
  Route::post('/menu', [MenuController::class, 'store'])->name('manajer.menu.store');
  Route::get('/menu/{menu}', [MenuController::class, 'show'])->name('manajer.menu.show');
  Route::get('/menu/{menu}/edit', [MenuController::class, 'edit'])->name('manajer.menu.edit');
  Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('manajer.menu.update');
  Route::patch('/menu/{menu}/status', [MenuController::class, 'toggleStatus'])->name('manajer.menu.status');

  // stok masuk (tidak ada edit & hapus, hanya catat dan lihat)
  Route::get('/stok', [StockController::class, 'index'])->name('manajer.stock');
  Route::get('/stok/tambah', [StockController::class, 'create'])->name('manajer.stock.create');
  Route::post('/stok', [StockController::class, 'store'])->name('manajer.stock.store');
  Route::get('/stok/{stockInLog}', [StockController::class, 'show'])->name('manajer.stock.show');

  // laporan
  Route::get('/laporan', [ReportController::class, 'index'])->name('manajer.report');
});

Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
  Route::get('/dashboard', fn() => view('kasir.dashboard'))->name('kasir.dashboard');

  // nama route tetap kasir.kasir_menu, jadi link di sidebar-kasir tidak perlu diubah
  Route::get('/kasir-menu', [KasirMenuController::class, 'index'])->name('kasir.kasir_menu');

  // transaction
  Route::get('/pesanan', [TransactionController::class, 'index'])->name('kasir.transaction');
  Route::get('/pesanan/tambah', [TransactionController::class, 'create'])->name('kasir.transaction.create');
  Route::get('/pesanan/{transaction}', [TransactionController::class, 'show'])->name('kasir.transaction.show');
  // aksi yang mengubah data memakai PATCH, bukan link GET
  Route::patch('/pesanan/{transaction}/status', [TransactionController::class, 'ubahStatus'])->name('kasir.transaction.status');
  Route::patch('/pesanan/{transaction}/batal', [TransactionController::class, 'batalkan'])->name('kasir.transaction.cancel');
  Route::post('/pesanan', [TransactionController::class, 'store'])->name('kasir.transaction.store');

  // reset password pelanggan; throttle membatasi tebak-tebakan nomor dan percobaan reset berulang
  Route::get('/reset-password', [CustomerPasswordController::class, 'index'])->middleware('throttle:20,1')->name('kasir.customer_password');
  Route::patch('/reset-password', [CustomerPasswordController::class, 'update'])->middleware('throttle:6,1')->name('kasir.customer_password.update');
});

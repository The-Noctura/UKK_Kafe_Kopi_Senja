<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::table('transactions', function (Blueprint $table) {
      // tambah nilai Dibatalkan; nullable ditulis ulang karena change() menimpa seluruh definisi kolom
      $table->enum('status', ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'])->nullable()->change();
    });
  }


  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('transactions', function (Blueprint $table) {
      // gagal kalau masih ada baris berstatus Dibatalkan; ubah dulu baris itu sebelum rollback
      $table->enum('status', ['Baru', 'Diproses', 'Selesai'])->nullable()->change();
    });
  }
};

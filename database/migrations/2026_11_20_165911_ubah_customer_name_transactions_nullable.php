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
      // nullable ditulis eksplisit karena change() menimpa seluruh definisi kolom;
      // kolom tidak dihapus supaya nama pada pesanan lama tetap ada
      $table->string('customer_name')->nullable()->change();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('transactions', function (Blueprint $table) {
      // gagal kalau sudah ada pesanan tanpa nama; isi dulu barisnya sebelum rollback
      $table->string('customer_name')->nullable(false)->change();
    });
  }
};

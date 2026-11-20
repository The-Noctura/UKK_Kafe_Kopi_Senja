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
    Schema::table('transaction_details', function (Blueprint $table) {
      // HPP satu porsi menu pada saat pesanan dibuat; total HPP baris = hpp x quantity.
      // bahan tanpa harga dihitung 0. 3 desimal, sama seperti kolom biaya di tabel transactions
      $table->decimal('hpp', 14, 3)->after('price');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('transaction_details', function (Blueprint $table) {
      // hapus kolom yang ditambahkan di up()
      $table->dropColumn('hpp');
    });
  }
};

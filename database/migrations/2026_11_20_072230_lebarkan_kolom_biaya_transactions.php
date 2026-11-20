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
      // 3 desimal = hasil terpanjang dari rumus service (5%) dan pajak (10%) untuk harga bulat
      // default(0) ditulis ulang karena change() menimpa seluruh definisi kolom
      $table->decimal('service_charge', 14, 3)->default(0)->change();
      $table->decimal('tax', 14, 3)->default(0)->change();
      $table->decimal('total', 14, 3)->change();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('transactions', function (Blueprint $table) {
      $table->decimal('service_charge', 14, 2)->default(0)->change();
      $table->decimal('tax', 14, 2)->default(0)->change();
      $table->decimal('total', 14, 2)->change();
    });
  }
};

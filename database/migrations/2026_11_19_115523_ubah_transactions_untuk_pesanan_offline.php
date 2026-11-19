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
      // pesanan offline: kasir hanya mengetik nama pemesan, pelanggan tidak punya akun
      $table->string('customer_name')->after('cashier_id');

      // customer_id dibiarkan ada tapi boleh kosong; untuk alur offline nilainya selalu NULL
      $table->unsignedBigInteger('customer_id')->nullable()->change();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('transactions', function (Blueprint $table) {
      $table->dropColumn('customer_name');
      $table->unsignedBigInteger('customer_id')->nullable(false)->change();
    });
  }
};

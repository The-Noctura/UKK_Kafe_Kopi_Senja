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
    Schema::create('transaction_ingredients', function (Blueprint $table) {
      $table->id();
      // pesanan yang memotong stok
      $table->foreignId('transaction_id')->constrained()->restrictOnDelete();
      // bahan yang dipotong
      $table->foreignId('ingredient_id')->constrained()->restrictOnDelete();
      // jumlah yang benar-benar dipotong, 3 desimal sama seperti kolom stok
      $table->decimal('quantity', 12, 3);
      $table->timestamps();

      // satu pesanan hanya punya satu baris per bahan
      $table->unique(['transaction_id', 'ingredient_id']);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('transaction_ingredients');
  }
};

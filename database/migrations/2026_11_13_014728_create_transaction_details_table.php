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
    Schema::create('transaction_details', function (Blueprint $table) {
      $table->id();
      $table->foreignId('transaction_id')->constrained()->restrictOnDelete();
      $table->foreignId('ingredient_id')->constrained()->restrictOnDelete();
      $table->string('ingredient_name');
      $table->decimal('quantity', 12, 3);
      $table->decimal('unit_price', 14, 2);
      $table->decimal('subtotal', 14, 2);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('transaction_details');
  }
};

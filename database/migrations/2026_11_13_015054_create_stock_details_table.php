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
    Schema::create('stock_details', function (Blueprint $table) {
      $table->id();
      $table->foreignId('stock_in_log_id')->constrained()->restrictOnDelete();
      $table->foreignId('ingredient_id')->constrained()->restrictOnDelete();
      $table->decimal('quantity', 12, 3);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('stock_details');
  }
};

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
    Schema::create('recipe_details', function (Blueprint $table) {
      $table->id();
      $table->foreignId('recipe_id')->constrained()->restrictOnDelete();
      $table->foreignId('ingredient_id')->constrained()->restrictOnDelete();
      $table->decimal('amount', 12, 3);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('recipe_details');
  }
};

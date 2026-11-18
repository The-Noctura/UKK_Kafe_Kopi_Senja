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
    Schema::create('menus', function (Blueprint $table) {
      $table->id();
      $table->foreignId('recipe_id')->nullable()->constrained()->restrictOnDelete();
      $table->string('menu_name', 100);
      $table->decimal('selling_price', 14, 2)->nullable();
      $table->enum('kategori', ['Minuman', 'Makanan']);
      $table->enum('status', ['Aktif', 'Nonaktif'])->nullable();
      $table->enum('availability_status', ['Tersedia', 'Habis'])->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('menus');
  }
};

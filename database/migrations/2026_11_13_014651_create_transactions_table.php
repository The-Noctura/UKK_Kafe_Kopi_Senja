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
    Schema::create('transactions', function (Blueprint $table) {
      $table->id();
      $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
      $table->foreignId('cashier_id')->constrained('users')->restrictOnDelete();
      $table->timestamp('transaction_date');
      $table->integer('table_number')->nullable();
      $table->decimal('subtotal', 14, 2);
      $table->decimal('service_charge', 14, 2)->default(0);
      $table->decimal('tax', 14, 2)->default(0);
      $table->decimal('total', 14, 2);
      $table->enum('payment_method', ['Tunai', 'Qris'])->nullable();
      $table->enum('status', ['Baru', 'Diproses', 'Selesai'])->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('transactions');
  }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
  protected $fillable = [
    'customer_id',
    'customer_name',
    'cashier_id',
    'transaction_date',
    'table_number',
    'subtotal',
    'service_charge',
    'tax',
    'total',
    'payment_method',
    'status'
  ];

  // transaction_date dibaca sebagai objek tanggal (Carbon), supaya di view bisa dipanggil ->format()
  protected $casts = [
    'transaction_date' => 'datetime',
  ];

  public function cashier(): BelongsTo
  {
    // argumen kedua adalah nama kolom foreign key di tabel transactions
    return $this->belongsTo(User::class, 'cashier_id');
  }

  public function customer(): BelongsTo
  {
    return $this->belongsTo(User::class, 'customer_id');
  }

  public function transactionDetails(): HasMany
  {
    return $this->hasMany(TransactionDetail::class);
  }

  // catatan bahan yang dipotong saat pesanan ini dibuat; dibaca saat pembatalan
  public function transactionIngredients(): HasMany
  {
    return $this->hasMany(TransactionIngredient::class);
  }
}

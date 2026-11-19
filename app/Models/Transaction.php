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

  public function cashier(): BelongsTo
  {
    return $this->belongsTo(User::class, 'cashier');
  }

  public function customer(): BelongsTo
  {
    return $this->belongsTo(User::class, 'customer');
  }

  public function transactionDetails(): HasMany
  {
    return $this->hasMany(TransactionDetail::class);
  }
}

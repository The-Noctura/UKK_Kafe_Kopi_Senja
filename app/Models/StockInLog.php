<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockInLog extends Model
{
  protected $fillable = [
    'stock_date_in'
  ];

  // dibaca sebagai objek tanggal (Carbon), supaya di view bisa ->translatedFormat()
  protected $casts = [
    'stock_date_in' => 'datetime',
  ];

  public function stockDetail(): HasMany
  {
    return $this->hasMany(StockDetail::class);
  }
}

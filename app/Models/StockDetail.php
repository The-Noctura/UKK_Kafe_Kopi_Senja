<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockDetail extends Model
{
  protected $fillable = [
    'stock_in_log_id',
    'ingredient_id',
    'quantity'
  ];

  // satu detail milik satu log stok masuk (nama tunggal, sesuai artinya)
  public function stockInLog(): BelongsTo
  {
    return $this->belongsTo(StockInLog::class);
  }

  public function ingredient(): BelongsTo
  {
    return $this->belongsTo(Ingredient::class);
  }
}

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

  public function stockInLogs(): BelongsTo
  {
    return $this->belongsTo(StockInLog::class);
  }

  public function ingredient(): BelongsTo
  {
    return $this->belongsTo(Ingredient::class);
  }
}

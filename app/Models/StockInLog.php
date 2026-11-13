<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockInLog extends Model
{
  protected $fillable = [
    'stock_date_in'
  ];

  public function stockDetail(): HasMany
  {
    return $this->hasMany(StockDetail::class);
  }
}

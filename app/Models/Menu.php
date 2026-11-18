<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
  protected $fillable = [
    'recipe_id',
    'menu_name',
    'menu_image',
    'kategori',
    'selling_price',
    'status',
    'availability_status'
  ];

  public function recipe(): BelongsTo
  {
    return $this->belongsTo(Recipe::class);
  }

  public function transactionDetails(): HasMany
  {
    return $this->hasMany(TransactionDetail::class);
  }
}

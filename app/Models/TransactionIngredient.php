<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionIngredient extends Model
{
  protected $fillable = [
    'transaction_id',
    'ingredient_id',
    'quantity'
  ];

  public function transaction(): BelongsTo
  {
    return $this->belongsTo(Transaction::class);
  }

  public function ingredient(): BelongsTo
  {
    return $this->belongsTo(Ingredient::class);
  }
}

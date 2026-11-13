<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
  protected $fillable = [
    'ingredient_name',
    'stock',
    'min_stock',
    'unit',
    'current_price',
    'price_updated_at'
  ];

  public function recipeDetails(): HasMany
  {
    return $this->hasMany(RecipeDetail::class);
  }

  public function stockDetails(): HasMany
  {
    return $this->hasMany(StockDetail::class);
  }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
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

  // price_updated_at dibaca sebagai objek tanggal (Carbon), bukan string,
  // supaya di view bisa langsung dipanggil ->translatedFormat()
  protected $casts = [
    'price_updated_at' => 'datetime',
  ];

  public function recipeDetails(): HasMany
  {
    return $this->hasMany(RecipeDetail::class);
  }

  public function stockDetails(): HasMany
  {
    return $this->hasMany(StockDetail::class);
  }

  protected function qty(): Attribute
  {
    return Attribute::get(fn() => str_replace('.', ',', (float) $this->stock));
  }

  protected function minQty(): Attribute
  {
    return Attribute::get(fn() => str_replace('.', ',', (float) $this->min_stock));
  }
}

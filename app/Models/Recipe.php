<?php

namespace App\Models;

use App\Models\Menu;
use App\Models\RecipeDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
  protected $fillable = [
    'recipe_name',
  ];

  public function recipeDetails(): HasMany
  {
    return $this->hasMany(RecipeDetail::class);
  }

  public function menu(): HasMany
  {
    return $this->hasMany(Menu::class);
  }

  // status ketersediaan menu dari resep ini: Tersedia hanya jika stok SEMUA bahan cukup untuk 1 porsi
  public function availabilityStatus(): string
  {
    // every(): berhenti begitu ada satu bahan yang kurang
    $cukup = $this->recipeDetails->every(function ($recipeDetail) {
      // stok bahan yang ada di gudang saat ini
      $stok = (float) $recipeDetail->ingredient->stock;

      // takaran bahan yang dibutuhkan untuk 1 porsi menu
      $takaran = (float) $recipeDetail->amount;

      // true = bahan ini cukup; false = kurang
      return $stok >= $takaran;
    });

    return $cukup ? 'Tersedia' : 'Habis';
  }
}

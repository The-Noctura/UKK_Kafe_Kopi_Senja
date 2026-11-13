<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
  protected $fillable = [
    'recipe_name',
    'status'
  ];

  public function recipeDetails(): HasMany
  {
    return $this->hasMany(RecipeDetail::class);
  }

  public function menu(): HasMany
  {
    return $this->hasMany(Menu::class);
  }
}

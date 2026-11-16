<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $recipes = [
      ['recipe_name' => 'Espresso', 'status' => 'Aktif'],
      ['recipe_name' => 'Americano', 'status' => 'Aktif'],
      ['recipe_name' => 'Cappuccino', 'status' => 'Aktif'],
      ['recipe_name' => 'Caffe Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Flat White', 'status' => 'Aktif'],
      ['recipe_name' => 'Cafe Mocha', 'status' => 'Aktif'],
      ['recipe_name' => 'Caramel Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Vanilla Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Hazelnut Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Kopi Susu Gula Aren', 'status' => 'Aktif'],
      ['recipe_name' => 'Kopi Susu Vanilla', 'status' => 'Aktif'],
      ['recipe_name' => 'Cold Brew', 'status' => 'Aktif'],
      ['recipe_name' => 'Iced Americano', 'status' => 'Aktif'],
      ['recipe_name' => 'Iced Caramel Macchiato', 'status' => 'Aktif'],
      ['recipe_name' => 'Matcha Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Chocolate Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Red Velvet Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Taro Latte', 'status' => 'Aktif'],
      ['recipe_name' => 'Kopi Tubruk', 'status' => 'Nonakitf'],
      ['recipe_name' => 'Teh Susu', 'status' => 'Nonakitf'],
    ];

    foreach ($recipes as $recipeData) {
      Recipe::updateOrCreate(
        ['recipe_name' => $recipeData['recipe_name']],
        ['status' => $recipeData['status']],
      );
    }
  }
}

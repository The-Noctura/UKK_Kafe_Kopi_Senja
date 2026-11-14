<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $ingredients = [
      [
        'ingredient_name' => 'Biji Kopi',
        'stock' => 5000,
        'min_stock' => 1000,
        'unit' => 'g',
        'current_price' => 250,
      ],
      [
        'ingredient_name' => 'Susu UHT',
        'stock' => 10000,
        'min_stock' => 2000,
        'unit' => 'ml',
        'current_price' => 20,
      ],
      [
        'ingredient_name' => 'Gula Pasir',
        'stock' => 5000,
        'min_stock' => 1000,
        'unit' => 'g',
        'current_price' => 18,
      ],
      [
        'ingredient_name' => 'Cokelat Bubuk',
        'stock' => 3000,
        'min_stock' => 500,
        'unit' => 'g',
        'current_price' => 120,
      ],
      [
        'ingredient_name' => 'Teh',
        'stock' => 2000,
        'min_stock' => 400,
        'unit' => 'g',
        'current_price' => 80,
      ],
      [
        'ingredient_name' => 'Sirup Vanilla',
        'stock' => 3000,
        'min_stock' => 500,
        'unit' => 'ml',
        'current_price' => 50,
      ],
      [
        'ingredient_name' => 'Air Mineral',
        'stock' => 20000,
        'min_stock' => 5000,
        'unit' => 'ml',
        'current_price' => 2,
      ],
      [
        'ingredient_name' => 'Gelas Plastik',
        'stock' => 200,
        'min_stock' => 50,
        'unit' => 'pcs',
        'current_price' => 500,
      ],
    ];

    foreach ($ingredients as $ingredientData) {
      Ingredient::updateOrCreate(
        ['ingredient_name' => $ingredientData['ingredient_name']],
        [
          ...$ingredientData,
          'price_updated_at' => now(),
        ],
      );
    }
  }
}

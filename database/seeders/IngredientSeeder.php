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
      [
        'ingredient_name' => 'Krimer',
        'stock' => 2000,
        'min_stock' => 2000,
        'unit' => 'g',
        'current_price' => 35,
      ],
      [
        'ingredient_name' => 'Susu Kental Manis',
        'stock' => 1500,
        'min_stock' => 2000,
        'unit' => 'ml',
        'current_price' => 30,
      ],
      [
        'ingredient_name' => 'Matcha Bubuk',
        'stock' => 800,
        'min_stock' => 500,
        'unit' => 'g',
        'current_price' => 180,
      ],
      [
        'ingredient_name' => 'Bubuk Red Velvet',
        'stock' => 500,
        'min_stock' => 500,
        'unit' => 'g',
        'current_price' => 150,
      ],
      [
        'ingredient_name' => 'Sirup Caramel',
        'stock' => 400,
        'min_stock' => 600,
        'unit' => 'ml',
        'current_price' => 55,
      ],
      [
        'ingredient_name' => 'Sirup Hazelnut',
        'stock' => 1000,
        'min_stock' => 500,
        'unit' => 'ml',
        'current_price' => 60,
      ],
      [
        'ingredient_name' => 'Es Batu',
        'stock' => 5000,
        'min_stock' => 5000,
        'unit' => 'g',
        'current_price' => 1,
      ],
      [
        'ingredient_name' => 'Susu Almond',
        'stock' => 3000,
        'min_stock' => 4000,
        'unit' => 'ml',
        'current_price' => 45,
      ],
      [
        'ingredient_name' => 'Krimer Kental Manis',
        'stock' => 2500,
        'min_stock' => 1500,
        'unit' => 'ml',
        'current_price' => 32,
      ],
      [
        'ingredient_name' => 'Bubuk Taro',
        'stock' => 700,
        'min_stock' => 700,
        'unit' => 'g',
        'current_price' => 140,
      ],
      [
        'ingredient_name' => 'Sedotan',
        'stock' => 300,
        'min_stock' => 500,
        'unit' => 'pcs',
        'current_price' => 100,
      ],
      [
        'ingredient_name' => 'Tutup Gelas',
        'stock' => 800,
        'min_stock' => 400,
        'unit' => 'pcs',
        'current_price' => 150,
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

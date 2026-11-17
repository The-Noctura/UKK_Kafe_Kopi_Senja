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
            ['recipe_name' => 'Espresso'],
            ['recipe_name' => 'Americano'],
            ['recipe_name' => 'Cappuccino'],
            ['recipe_name' => 'Caffe Latte'],
            ['recipe_name' => 'Flat White'],
            ['recipe_name' => 'Cafe Mocha'],
            ['recipe_name' => 'Caramel Latte'],
            ['recipe_name' => 'Vanilla Latte'],
            ['recipe_name' => 'Hazelnut Latte'],
            ['recipe_name' => 'Kopi Susu Gula Aren'],
            ['recipe_name' => 'Kopi Susu Vanilla'],
            ['recipe_name' => 'Cold Brew'],
            ['recipe_name' => 'Iced Americano'],
            ['recipe_name' => 'Iced Caramel Macchiato'],
            ['recipe_name' => 'Matcha Latte'],
            ['recipe_name' => 'Chocolate Latte'],
            ['recipe_name' => 'Red Velvet Latte'],
            ['recipe_name' => 'Taro Latte'],
            ['recipe_name' => 'Kopi Tubruk'],
            ['recipe_name' => 'Teh Susu'],
        ];

        foreach ($recipes as $recipeData) {
            Recipe::updateOrCreate(
                ['recipe_name' => $recipeData['recipe_name']],
            );
        }
    }
}

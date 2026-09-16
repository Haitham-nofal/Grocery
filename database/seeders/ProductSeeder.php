<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Only seed products under leaf (child) categories, i.e. those with a parent_id
        $leafCategoryIds = DB::table('categories')->whereNotNull('parent_id')->pluck('id');

        foreach ($leafCategoryIds as $categoryId) {
            $productCount = fake()->numberBetween(4, 8);

            for ($i = 0; $i < $productCount; $i++) {
                $price = fake()->randomFloat(2, 10, 500);
                $hasDiscount = fake()->boolean(30);

                DB::table('products')->insert([
                    'category_id' => $categoryId,
                    'type' => fake()->randomElement(['organic', 'fresh', 'frozen']),
                    'name' => ucfirst(fake()->words(fake()->numberBetween(2, 3), true)),
                    'brand' => fake()->randomElement(['Organic Valley', 'Green Giant', 'Dole', 'Del Monte', 'Nestle', 'Kraft', 'Fresh Express', 'Horizon Organic']),
                    'descreption' => fake()->paragraph(3),
                    'how_to_use' => fake()->boolean(50) ? fake()->sentence(10) : null,
                    'image' => 'https://picsum.photos/seed/'.fake()->uuid().'/400/400',
                    'quantity' => fake()->numberBetween(0, 300),
                    'price' => $price,
                    'discount_price' => $hasDiscount ? round($price * fake()->randomFloat(2, 0.5, 0.9), 2) : null,
                ]);
            }
        }
    }
}

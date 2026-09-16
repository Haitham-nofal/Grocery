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

        $products = [
            'Organic Cavendish Bananas',
            'Crisp Honeycrisp Apples',
            'Fresh Red Strawberries',
            'Seedless Green Grapes',
            'Hass Avocados',
            'Fresh Blueberries',
            'Sweet Navel Oranges',
            'Baby Spinach Leaves',
            'Fresh Broccoli Florets',
            'Roma Plum Tomatoes',
            'Organic Baby Carrots',
            'Yellow Bell Peppers',
            'Persian Cucumbers',
            'Whole Milk (1 Gallon)',
            'Low-Fat 2% Milk',
            'Unsweetened Almond Milk',
            'Oat Milk Creamy',
            'Sharp Cheddar Cheese Block',
            'Shredded Mozzarella Cheese',
            'Grade A Large Eggs (12-Pack)',
            'Pasture-Raised Organic Eggs',
            'Artisan Sourdough Bread',
            '100% Whole Wheat Bread',
            'Fresh Butter Croissants',
            'Brioche Hamburger Buns',
            'USDA Choice Ribeye Steak',
            'Lean Ground Beef 85/15',
            'Thick Cut Smoked Bacon',
            'Boneless Skinless Chicken Breasts',
            'Fresh Chicken Thighs',
            'Fresh Atlantic Salmon Fillet',
            '100% Pure Squeezed Orange Juice',
            'Sparkling Natural Mineral Water',
            'Classic Cola Can',
            'Sea Salt Kettle Potato Chips',
            'Dark Chocolate 72% Bar',
            'Lavender Dishwashing Liquid',
            'Ultra Absorbent Paper Towels',
            'Extra Virgin Olive Oil',
            'Organic Basmati Rice',
        ];

        $descriptions = [
            'Carefully sourced and selected at peak freshness to ensure maximum flavor, quality, and nutritional value for your everyday meals.',
            'High quality grocery essential, packed with natural goodness and delivered fresh to keep your kitchen pantry well-stocked.',
            'Premium grocery product, selected with care to bring wholesome taste and rich texture directly to your dining table.',
            'A kitchen favorite made from top-grade ingredients, perfect for quick snacks, healthy lunches, or hearty family dinners.',
            'Delicious and wholesome, crafted to meet high quality standards and satisfy your daily nutritional and dietary needs.',
            'Sustainably sourced and gently handled to preserve authentic flavor, aroma, and essential natural nutrients.',
            'Freshly harvested and packed under strict quality control to bring farm-fresh goodness straight to your home.',
            'A versatile staple suitable for everyday cooking, baking, or enjoying on its own as part of a balanced diet.',
        ];

        $howToUse = [
            'Store in a cool, dry place away from direct sunlight.',
            'Keep refrigerated after opening and consume within 3 to 5 days for optimal freshness.',
            'Rinse thoroughly under cold running water before preparing or consuming.',
            'Ready to eat directly from the package or use as a key ingredient in your favorite recipes.',
            'Keep frozen at or below -18°C. Thaw safely in the refrigerator before cooking.',
            'Shake well before opening and serve chilled for the best refreshing taste.',
            'Cook thoroughly to the recommended temperature before serving.',
            'Reseal tightly after opening to preserve freshness and natural aroma.',
        ];

        foreach ($leafCategoryIds as $categoryId) {
            $productCount = fake()->numberBetween(4, 8);

            for ($i = 0; $i < $productCount; $i++) {
                $price = fake()->randomFloat(2, 10, 500);
                $hasDiscount = fake()->boolean(30);

                DB::table('products')->insert([
                    'category_id' => $categoryId,
                    'type' => fake()->randomElement(['organic', 'fresh', 'frozen']),
                    'name' => fake()->randomElement($products),
                    'brand' => fake()->randomElement(['Organic Valley', 'Green Giant', 'Dole', 'Del Monte', 'Nestle', 'Kraft', 'Fresh Express', 'Horizon Organic']),
                    'descreption' => fake()->randomElement($descriptions),
                    'how_to_use' => fake()->boolean(60) ? fake()->randomElement($howToUse) : null,
                    'image' => 'https://picsum.photos/seed/'.fake()->uuid().'/400/400',
                    'quantity' => fake()->numberBetween(0, 300),
                    'price' => $price,
                    'discount_price' => $hasDiscount ? round($price * fake()->randomFloat(2, 0.5, 0.9), 2) : null,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductAttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attributePool = [
            'Weight'  => ['250g', '500g', '1kg', '2kg', '5kg'],
            'Brand'   => ['Fresh Farm', 'Green Valley', 'Nile Dairy', 'Local Market', 'Organic Co.'],
            'Origin'  => ['Egypt', 'Imported', 'Local Farm'],
            'Storage' => ['Keep refrigerated', 'Store in a cool dry place', 'Freeze after opening'],
        ];

        $productIds = DB::table('products')->pluck('id');

        foreach ($productIds as $productId) {
            $sortOrder = 0;
            // pick 2-4 random attributes for each product
            $chosenAttributes = collect($attributePool)->random(fake()->numberBetween(2, 4));

            foreach ($chosenAttributes as $attrName => $values) {
                DB::table('product_attributes')->insert([
                    'product_id' => $productId,
                    'name'       => $attrName,
                    'value'      => fake()->randomElement($values),
                    'sort_order' => $sortOrder++,
                ]);
            }
        }
    }
}

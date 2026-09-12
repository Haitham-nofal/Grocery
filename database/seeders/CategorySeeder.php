<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $mainCategories = [
            ['name_en' => 'Uncategorized', 'name_ar' => 'غير مصنف', 'children' => []],
            ['name_en' => 'Fruits & Vegetables', 'name_ar' => 'خضروات وفواكه', 'children' => [
                ['name_en' => 'Fresh Fruits', 'name_ar' => 'فاكهة طازجة'],
                ['name_en' => 'Fresh Vegetables', 'name_ar' => 'خضروات طازجة'],
            ]],
            ['name_en' => 'Dairy & Eggs', 'name_ar' => 'ألبان وبيض', 'children' => [
                ['name_en' => 'Milk', 'name_ar' => 'لبن'],
                ['name_en' => 'Cheese', 'name_ar' => 'جبن'],
                ['name_en' => 'Eggs', 'name_ar' => 'بيض'],
            ]],
            ['name_en' => 'Bakery', 'name_ar' => 'مخبوزات', 'children' => [
                ['name_en' => 'Bread', 'name_ar' => 'عيش'],
                ['name_en' => 'Pastries', 'name_ar' => 'معجنات'],
            ]],
            ['name_en' => 'Meat & Poultry', 'name_ar' => 'لحوم ودواجن', 'children' => [
                ['name_en' => 'Red Meat', 'name_ar' => 'لحوم حمراء'],
                ['name_en' => 'Poultry', 'name_ar' => 'دواجن'],
            ]],
            ['name_en' => 'Beverages', 'name_ar' => 'مشروبات', 'children' => [
                ['name_en' => 'Juices', 'name_ar' => 'عصائر'],
                ['name_en' => 'Soft Drinks', 'name_ar' => 'مشروبات غازية'],
            ]],
            ['name_en' => 'Snacks', 'name_ar' => 'سناكس', 'children' => [
                ['name_en' => 'Chips', 'name_ar' => 'شيبسي'],
                ['name_en' => 'Chocolate', 'name_ar' => 'شوكولاتة'],
            ]],
            ['name_en' => 'Household', 'name_ar' => 'مستلزمات منزلية', 'children' => [
                ['name_en' => 'Cleaning Supplies', 'name_ar' => 'مستلزمات تنظيف'],
                ['name_en' => 'Paper Products', 'name_ar' => 'منتجات ورقية'],
            ]],
        ];

        foreach ($mainCategories as $main) {
            $parentId = DB::table('categories')->insertGetId([
                'parent_id' => null,
                'name_en' => $main['name_en'],
                'name_ar' => $main['name_ar'],
            ]);

            foreach ($main['children'] as $child) {
                DB::table('categories')->insert([
                    'parent_id' => $parentId,
                    'name_en' => $child['name_en'],
                    'name_ar' => $child['name_ar'],
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntroSeeder extends Seeder
{
    public function run(): void
    {
        $intros = [
            ['title' => 'Welcome to Grocery App',   'body' => 'Order fresh groceries anytime, anywhere.'],
            ['title' => 'Fast Delivery',              'body' => 'Get your groceries delivered in under an hour.'],
            ['title' => 'Track Your Order',           'body' => 'Follow your delivery in real time on the map.'],
            ['title' => 'Smart Shopping Lists',       'body' => 'Save your favorite items for quick reordering.'],
        ];

        foreach ($intros as $intro) {
            DB::table('intros')->insert([
                'image'     => 'https://picsum.photos/seed/' . fake()->uuid() . '/800/800',
                'title'     => $intro['title'],
                'body'      => $intro['body'],
                'is_active' => true,
            ]);
        }
    }
}

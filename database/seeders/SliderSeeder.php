<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            ['title' => 'Fresh Fruits Every Day',    'body' => 'Get the freshest fruits delivered to your door.',       'link' => '/categories/fresh-fruits'],
            ['title' => 'Up to 30% Off Dairy',        'body' => 'Special discounts on all dairy products this week.',    'link' => '/categories/dairy-eggs'],
            ['title' => 'Free Delivery Over 300 EGP', 'body' => 'Shop more, save more with free delivery on big orders.', 'link' => '/promotions/free-delivery'],
            ['title' => 'New Bakery Arrivals',        'body' => 'Freshly baked bread and pastries daily.',                'link' => '/categories/bakery'],
        ];

        foreach ($sliders as $slider) {
            DB::table('sliders')->insert([
                'image'     => 'https://picsum.photos/seed/' . fake()->uuid() . '/1200/400',
                'title'     => $slider['title'],
                'body'      => $slider['body'],
                'link'      => $slider['link'],
                'is_active' => true,
            ]);
        }
    }
}

<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Promotion>
 */
class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'subtitle' => fake()->sentence(6),
            'button_text' => 'Shop Now',
            'link' => '/admin/catalog/pricing',
            'image_path' => fake()->imageUrl(800, 400, 'food'),
            'active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}

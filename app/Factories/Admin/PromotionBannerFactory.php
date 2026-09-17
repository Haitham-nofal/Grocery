<?php

namespace App\Factories\Admin;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Collection;

class PromotionBannerFactory
{
    /**
     * Get all promotional banners ordered by sort order.
     */
    public function all(): Collection
    {
        return Promotion::query()->orderBy('sort_order')->latest('id')->get();
    }

    /**
     * Find a promotional banner by ID.
     */
    public function find(int $id): Promotion
    {
        return Promotion::query()->findOrFail($id);
    }

    /**
     * Create and persist a new promotional banner in the database.
     */
    public function create(array $attributes): Promotion
    {
        return Promotion::query()->create($attributes);
    }

    /**
     * Update an existing promotional banner in the database.
     */
    public function update(int|Promotion $promotion, array $attributes): Promotion
    {
        $model = $promotion instanceof Promotion ? $promotion : $this->find($promotion);
        $model->update($attributes);

        return $model;
    }

    /**
     * Delete a promotional banner from the database.
     */
    public function delete(int|Promotion $promotion): bool
    {
        $model = $promotion instanceof Promotion ? $promotion : $this->find($promotion);

        return (bool) $model->delete();
    }
}

<?php

namespace App\Contracts\Products;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function getPaginated(?Category $category, ?string $search, int $perPage = 12): LengthAwarePaginator;

    public function findWithDetails(Product $product): object;

    public function create(array $data): object;

    public function update(Product $product, array $data): bool;

    public function delete(Product $product): bool;

    public function getInventory(): Collection;

    public function getLowStock(int $threshold): Collection;

    public function getDiscounted(): Collection;

    public function updateStockQuantity(Product $product, int $quantity, string $operation): bool;

    public function updatePricingData(Product $product, float $price, ?float $discountPrice): bool;
}

<?php

namespace App\Repositories\Products;

use App\Contracts\Products\ProductRepositoryInterface;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function getPaginated(?Category $category, ?string $search, int $perPage = 12): LengthAwarePaginator
    {
        // Implementation for fetching paginated products based on category and search criteria
        if (! empty($search)) {
            return Product::search($search)
                ->when($category, fn ($q) => $q->where('category_id', $category->id))
                ->query(fn ($q) => $q->with(['category', 'ratings']))
                ->paginate($perPage);
        }

        return Product::query()
            ->with(['category', 'ratings'])
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->latest('id')
            ->paginate($perPage);

    }

    public function findWithDetails(Product $product): object
    {
        return Product::query()->with(['category', 'attributes', 'ratings.user', 'views'])->find($product->id);
    }

    public function create(array $data): Product
    {
        return Product::query()->create($data);
    }

    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    public function getInventory(): Collection
    {
        return Product::query()->with('category')->orderBy('quantity', 'asc')->get();
    }

    public function getLowStock(int $threshold): Collection
    {
        return Product::query()->with('category')->where('quantity', '<=', $threshold)->orderBy('quantity', 'asc')->get();
    }

    public function getDiscounted(): Collection
    {
        return Product::query()->with('category')->whereNotNull('discount_price')->get();
    }

    // جوه ProductRepository.php
    public function updateStockQuantity(Product $product, int $quantity, string $operation): bool
    {
        if ($operation === 'add') {
            $product->quantity += $quantity;
        } elseif ($operation === 'deduct') {
            $product->quantity = max(0, $product->quantity - $quantity);
        } else {
            $product->quantity = $quantity;
        }

        return $product->save();
    }

    public function updatePricingData(Product $product, float $price, ?float $discountPrice): bool
    {
        $product->price = $price;
        $product->discount_price = $discountPrice;

        return $product->save();
    }
}

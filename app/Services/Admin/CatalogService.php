<?php

namespace App\Services\Admin;

use App\Contracts\Products\ProductRepositoryInterface;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class CatalogService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    public function getProducts(?Category $category = null, ?string $search = null): LengthAwarePaginator
    {

        return $this->productRepository->getPaginated($category, $search);
    }

    public function getProductDetails(Product $product): object
    {
        return $this->productRepository->findWithDetails($product);
    }

    public function storeProduct(array $data): Product
    {
        $data = $this->applyPricingLogic($data);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $path = $data['image']->store('products', 'public');
            $data['image'] = 'storage/'.$path;
        }

        return $this->productRepository->create($data);
    }

    public function updateProduct(Product $product, array $data): bool
    {
        $data = $this->applyPricingLogic($data);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($product->image) {

                $oldPath = str_replace('storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $data['image']->store('products', 'public');
            $data['image'] = 'storage/'.$path; // 👈 توحيد المسار هنا
        }

        return $this->productRepository->update($product, $data);
    }

    public function deleteProduct(Product $product): bool
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        return $this->productRepository->delete($product);
    }

    public function updateStock(Product $product, int $quantity, string $operation): bool
    {
        if ($operation === 'decrement' && $product->quantity < $quantity) {
            throw new InvalidArgumentException('الكمية المراد سحبها أكبر من الكمية المتاحة في المخزون.');
        }

        return $this->productRepository->updateStockQuantity($product, $quantity, $operation);
    }

    public function updatePricing(Product $product, float $price, ?float $discountPrice = null): bool
    {
        if ($price <= 0) {
            throw new InvalidArgumentException('سعر المنتج يجب أن يكون أكبر من الصفر.');
        }

        if ($discountPrice !== null && $discountPrice >= $price) {
            throw new InvalidArgumentException('سعر الخصم يجب أن يكون أقل من السعر الأصلي.');
        }

        return $this->productRepository->updatePricingData($product, $price, $discountPrice);
    }

    protected function applyPricingLogic(array $data): array
    {
        if (isset($data['price'])) {
            $price = (float) $data['price'];
            $discountPrice = isset($data['discount_price']) ? (float) $data['discount_price'] : null;

            if ($discountPrice !== null && $discountPrice >= $price) {
                throw new InvalidArgumentException('سعر الخصم يجب أن يكون أقل من السعر الأصلي.');
            }

            if ($discountPrice && $discountPrice > 0) {
                $data['discount_percentage'] = round((($price - $discountPrice) / $price) * 100);
            } else {
                $data['discount_price'] = null;
                $data['discount_percentage'] = null;
            }
        }

        return $data;

    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdatePricingRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Requests\Admin\UpdateStockRequest;
use App\Services\Admin\CatalogService;
use App\Services\Admin\CategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected CatalogService $catalogService,
        protected CategoryService $categoryService
    ) {}

    public function index(Request $request): View
    {
        $categoryId = $request->query('category_id') ? (int) $request->query('category_id') : null;
        $search = $request->query('search');

        $products = $this->catalogService->getProducts($categoryId, $search);
        $categories = $this->categoryService->getAllCategories();

        return view('admin.catalog.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = $this->categoryService->getAllCategories();

        return view('admin.catalog.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->catalogService->storeProduct($request->validated());

        return redirect()->route('admin.catalog.products.index')->with('success', 'Product created successfully.');
    }

    public function show(int $id): View
    {
        $product = $this->catalogService->getProductDetails($id);

        return view('admin.catalog.products.show', compact('product'));
    }

    public function edit(int $id): View
    {
        $product = $this->catalogService->getProductDetails($id);
        $categories = $this->categoryService->getAllCategories();

        return view('admin.catalog.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        $this->catalogService->updateProduct($id, $request->validated());

        return redirect()->route('admin.catalog.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->catalogService->deleteProduct($id);

        return redirect()->route('admin.catalog.products.index')->with('success', 'Product deleted successfully.');
    }

    public function inventory(): View
    {
        $inventory = $this->catalogService->getInventoryData();

        return view('admin.catalog.inventory.index', compact('inventory'));
    }

    public function updateStock(UpdateStockRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->catalogService->updateStock(
            $validated['product_id'],
            $validated['quantity'],
            $validated['operation'],
            $validated['reason'] ?? null
        );

        return back()->with('success', 'Inventory stock updated successfully.');
    }

    public function lowStock(): View
    {
        $lowStockProducts = $this->catalogService->getLowStockProducts();

        return view('admin.catalog.inventory.low-stock', compact('lowStockProducts'));
    }

    public function pricingOffers(): View
    {
        $products = $this->catalogService->getPricingOffers();

        return view('admin.catalog.pricing.index', compact('products'));
    }

    public function updatePricing(UpdatePricingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->catalogService->updatePricing(
            $validated['product_id'],
            (float) $validated['price'],
            isset($validated['discount_price']) ? (float) $validated['discount_price'] : null
        );

        return back()->with('success', 'Product pricing updated successfully.');
    }
}

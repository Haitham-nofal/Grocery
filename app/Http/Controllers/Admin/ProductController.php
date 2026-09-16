<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdatePricingRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Requests\Admin\UpdateStockRequest;
use App\Models\Category;
use App\Models\Product;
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
        $category = $request->filled('category_id') ? Category::find($request->query('category_id')) : null;
        $search = $request->query('search');

        $products = $this->catalogService->getProducts($category, $search);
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

    public function show(Product $product): View
    {
        $productDetails = $this->catalogService->getProductDetails($product);

        return view('admin.catalog.products.show', ['product' => $productDetails]);
    }

    public function edit(Product $product): View
    {
        $productDetails = $this->catalogService->getProductDetails($product);
        $categories = $this->categoryService->getAllCategories();

        return view('admin.catalog.products.edit', ['product' => $productDetails, 'categories' => $categories]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->catalogService->updateProduct($product, $request->validated());

        return redirect()->route('admin.catalog.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->catalogService->deleteProduct($product);

        return redirect()->route('admin.catalog.products.index')->with('success', 'Product deleted successfully.');
    }

    public function inventory(): View
    {
        $inventory = $this->catalogService->getProducts();

        return view('admin.catalog.inventory.index', compact('inventory'));
    }

    public function updateStock(UpdateStockRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $this->catalogService->updateStock(
            $product,
            (int) $validated['quantity'],
            $validated['operation']
        );

        return back()->with('success', 'Inventory stock updated successfully.');
    }

    public function lowStock(): View
    {
        $lowStockProducts = Product::where('quantity', '<=', 15)->get();

        return view('admin.catalog.inventory.low-stock', compact('lowStockProducts'));
    }

    public function pricingOffers(): View
    {
        $products = Product::whereNotNull('discount_price')->get();

        return view('admin.catalog.pricing.index', compact('products'));
    }

    public function updatePricing(UpdatePricingRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $this->catalogService->updatePricing(
            $product,
            (float) $validated['price'],
            isset($validated['discount_price']) ? (float) $validated['discount_price'] : null
        );

        return back()->with('success', 'Product pricing updated successfully.');
    }
}

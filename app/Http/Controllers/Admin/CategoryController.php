<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Services\Admin\CategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index(): View
    {
        $categories = $this->categoryService->getCategoriesTree();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parents = $this->categoryService->getAllCategories();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $request->validated();
        $this->categoryService->storeCategory($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(int $id): View
    {
        $category = $this->categoryService->getAllCategories()->firstWhere('id', $id) ?? (object) ['id' => $id, 'name_en' => 'Produce', 'name_ar' => 'منتجات طازجة', 'parent_id' => null];
        $parents = $this->categoryService->getAllCategories();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(UpdateCategoryRequest $request, int $id): RedirectResponse
    {
        $this->categoryService->updateCategory($id, $request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->categoryService->deleteCategory($id);

        return redirect()->route('admin.categories.index')->with('success', 'Category removed successfully.');
    }

    public function subcategories(): View
    {
        $subcategories = $this->categoryService->getSubcategories();

        return view('admin.categories.subcategories', compact('subcategories'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::parents()
            ->with(['children' => fn ($q) => $q->withCount('products')])
            ->withCount('products')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parents = Category::parents()->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        $parents = Category::parents()->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->name_en === 'Uncategorized') {
            return redirect()->route('admin.categories.index')->with('error', 'You cannot delete the default Uncategorized category.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category removed successfully.');
    }

    public function subcategories(): View
    {
        $subcategories = Category::subcategories()->with('parent')->withCount('products')->get();

        return view('admin.categories.subcategories', compact('subcategories'));
    }
}

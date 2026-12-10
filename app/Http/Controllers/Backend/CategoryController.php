<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->whereNull('category_id')
            ->whereNotNull('category_name')
            ->orderBy('category_name')
            ->get();

        return view('backend.category.category', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
        ]);

        $category = new Category;
        $category->category_name = $validated['category_name'];
        $category->save();

        return redirect()
            ->route('category.index')
            ->with('success', 'Category created successfully.');
    }

    public function storeSubcategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'sub_category_name' => ['required', 'string', 'max:255'],
        ]);

        $subcategory = new Category;
        $subcategory->category_id = $validated['category_id'];
        $subcategory->sub_category_name = $validated['sub_category_name'];
        $subcategory->save();

        return redirect()
            ->route('category.index')
            ->with('success', 'Subcategory created successfully.');
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $allCategories = Category::query()->orderBy('id')->get();

        $topLevelCategories = $allCategories
            ->whereNull('category_id')
            ->sortBy(fn (Category $category): string => mb_strtolower((string) ($category->category_name ?? $category->sub_category_name)))
            ->values();

        $subcategoriesByParent = $allCategories
            ->whereNotNull('category_id')
            ->sortBy(fn (Category $category): string => mb_strtolower((string) ($category->sub_category_name ?? $category->category_name)))
            ->groupBy('category_id');

        $categoryTree = $topLevelCategories
            ->map(fn (Category $category): array => $this->buildCategoryTreeNode($category, $subcategoriesByParent))
            ->all();

        $categoryOptions = $this->flattenCategoryTree($categoryTree);

        return view('backend.category.category', [
            'categories' => $topLevelCategories,
            'categoryOptions' => $categoryOptions,
            'categoryTree' => $categoryTree,
        ]);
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

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('category.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * @param  Collection<int|string, Collection<int, Category>>  $subcategories
     * @return array{id: int, name: string, path: string, children: array}
     */
    private function buildCategoryTreeNode(Category $category, Collection $subcategories, string $parentPath = ''): array
    {
        $name = (string) ($category->sub_category_name ?? $category->category_name);
        $path = $parentPath === '' ? $name : "{$parentPath} > {$name}";
        $children = $subcategories->get($category->id, collect());

        return [
            'id' => $category->id,
            'name' => $name,
            'path' => $path,
            'children' => $children
                ->map(fn (Category $child): array => $this->buildCategoryTreeNode($child, $subcategories, $path))
                ->all(),
        ];
    }

    /**
     * @param  array<int, array{id: int, name: string, path: string, children: array}>  $tree
     * @return array<int, array{id: int, path: string}>
     */
    private function flattenCategoryTree(array $tree): array
    {
        $options = [];

        foreach ($tree as $node) {
            $options[] = [
                'id' => $node['id'],
                'path' => $node['path'],
            ];
            array_push($options, ...$this->flattenCategoryTree($node['children']));
        }

        return $options;
    }
}

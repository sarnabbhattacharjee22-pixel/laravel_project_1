<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('category_name')->get();

        return view('backend.products.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $sourceText = $request->input('slug') ?: $request->input('title', '');
        $slug = $this->generateUniqueSlug($sourceText);

        dd([
            'title' => $request->input('title'),
            'raw_slug_input' => $request->input('slug'),
            'generated_slug' => $slug,
        ]);
    }

    private function generateUniqueSlug(string $value): string
    {
        $baseSlug = Str::slug($value) ?: 'product';
        $slug = $baseSlug;
        $counter = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    protected function detectProductCols(): array
    {
        $cols = Schema::hasTable('products') ? Schema::getColumnListing('products') : [];
        return [
            'cols' => $cols,
            'title' => collect(['title', 'name', 'product_name'])->first(fn ($c) => in_array($c, $cols)),
            'slug' => in_array('slug', $cols) ? 'slug' : null,
            'details' => collect(['details', 'description', 'short_description'])->first(fn ($c) => in_array($c, $cols)),
            'category_id' => in_array('category_id', $cols) ? 'category_id' : null,
            'regular_price' => collect(['regular_price', 'price'])->first(fn ($c) => in_array($c, $cols)),
            'offer_price' => collect(['offer_price', 'sale_price', 'discount_price'])->first(fn ($c) => in_array($c, $cols)),
            'image' => collect(['image', 'thumbnail', 'photo', 'featured_image'])->first(fn ($c) => in_array($c, $cols)),
            'in_stock' => collect(['in_stock', 'stock_status', 'stock'])->first(fn ($c) => in_array($c, $cols)),
            'is_active' => collect(['is_active', 'status', 'is_published'])->first(fn ($c) => in_array($c, $cols)),
        ];
    }

    protected function detectCategoryCols(): array
    {
        $cols = Schema::hasTable('categories') ? Schema::getColumnListing('categories') : [];
        return [
            'cols' => $cols,
            'name' => collect(['category_name', 'name', 'title'])->first(fn ($c) => in_array($c, $cols)),
            'sub' => in_array('sub_category_name', $cols) ? 'sub_category_name' : null,
            'slug' => in_array('slug', $cols) ? 'slug' : null,
        ];
    }

    protected function normalizeProduct($item, array $pCols, array $catMap = []): array
    {
        $title = $pCols['title'] ? (string) $item->{$pCols['title']} : 'Product #' . $item->id;
        $slug = $pCols['slug'] && !empty($item->{$pCols['slug']}) ? (string) $item->{$pCols['slug']} : (string) $item->id;
        $reg = $pCols['regular_price'] ? (float) ($item->{$pCols['regular_price']} ?? 0) : 0.0;
        $offer = $pCols['offer_price'] && $item->{$pCols['offer_price']} !== null && $item->{$pCols['offer_price']} !== ''
            ? (float) $item->{$pCols['offer_price']}
            : null;
        $effective = ($offer !== null && $offer > 0 && ($reg <= 0 || $offer < $reg)) ? $offer : $reg;
        $discount = ($offer !== null && $offer > 0 && $reg > $offer) ? (int) round((($reg - $offer) / $reg) * 100) : 0;

        $rawImg = $pCols['image'] ? $item->{$pCols['image']} : null;
        if ($rawImg) {
            $img = Str::startsWith($rawImg, ['http://', 'https://', '/'])
                ? $rawImg
                : (file_exists(public_path($rawImg)) ? asset($rawImg) : asset('storage/' . ltrim($rawImg, '/')));
        } else {
            $img = asset('frontend/assets/product-cabbage.png');
        }

        $inStock = true;
        if ($pCols['in_stock']) {
            $sv = $item->{$pCols['in_stock']};
            $inStock = is_numeric($sv) ? ((float) $sv > 0) : !in_array(strtolower((string) $sv), ['0', 'false', 'out_of_stock', 'no'], true);
        }

        $catId = $pCols['category_id'] ? $item->{$pCols['category_id']} : null;

        return [
            'id' => $item->id,
            'title' => $title,
            'slug' => $slug,
            'details' => $pCols['details'] ? (string) ($item->{$pCols['details']} ?? '') : '',
            'category_id' => $catId,
            'category_name' => $catId && isset($catMap[$catId]) ? $catMap[$catId] : 'Uncategorized',
            'regular_price' => $reg,
            'offer_price' => $offer,
            'effective_price' => $effective,
            'price_formatted' => '$' . number_format($effective, 2),
            'regular_formatted' => $discount > 0 ? '$' . number_format($reg, 2) : null,
            'discount_percent' => $discount,
            'image' => $img,
            'in_stock' => $inStock,
            'url' => route('frontend.product', ['slug' => $slug]),
        ];
    }

    protected function buildShopData(Request $request, string $seoSlug, string $defaultView = 'grid'): array
    {
        $pCols = $this->detectProductCols();
        $cCols = $this->detectCategoryCols();

        // Build Categories with product counts
        $rawCategories = Schema::hasTable('categories') ? Category::orderBy('id')->get() : collect();
        $catMap = [];
        $catCounts = [];
        if ($pCols['category_id'] && Schema::hasTable('products')) {
            $catCounts = Product::selectRaw("{$pCols['category_id']} as cid, COUNT(*) as total")
                ->groupBy($pCols['category_id'])
                ->pluck('total', 'cid')
                ->toArray();
        }

        $categories = $rawCategories->map(function ($cat) use ($cCols, $catCounts, &$catMap) {
            $name = $cCols['name'] ? trim((string) $cat->{$cCols['name']}) : 'Category #' . $cat->id;
            $sub = $cCols['sub'] ? trim((string) ($cat->{$cCols['sub']} ?? '')) : '';
            $label = $sub !== '' ? "{$name} › {$sub}" : $name;
            $catMap[$cat->id] = $label;
            return [
                'id' => $cat->id,
                'name' => $label,
                'slug' => $cCols['slug'] && !empty($cat->{$cCols['slug']}) ? (string) $cat->{$cCols['slug']} : (string) $cat->id,
                'count' => (int) ($catCounts[$cat->id] ?? 0),
            ];
        })->values();

        // Build Filtered Product Query
        $query = Product::query();

        // Only active/published products if column exists
        if ($pCols['is_active']) {
            $query->where(function ($sub) use ($pCols) {
                $sub->whereIn($pCols['is_active'], [1, '1', 'active', 'published', true])
                    ->orWhereNull($pCols['is_active']);
            });
        }

        // Category filter (accepts ID, slug, or name)
        $selectedCategory = trim((string) $request->query('category', ''));
        if ($selectedCategory !== '' && $pCols['category_id']) {
            $matchedCat = $categories->first(fn ($c) =>
                (string) $c['id'] === $selectedCategory
                || strtolower($c['slug']) === strtolower($selectedCategory)
                || str_contains(strtolower($c['name']), strtolower($selectedCategory))
            );
            if ($matchedCat) {
                $query->where($pCols['category_id'], $matchedCat['id']);
                $selectedCategory = (string) $matchedCat['id'];
            }
        }

        // Keyword search
        $q = trim((string) $request->query('q', ''));
        if ($q !== '' && $pCols['title']) {
            $query->where(function ($sub) use ($q, $pCols) {
                $sub->where($pCols['title'], 'like', "%{$q}%");
                if ($pCols['details']) $sub->orWhere($pCols['details'], 'like', "%{$q}%");
                if ($pCols['slug']) $sub->orWhere($pCols['slug'], 'like', "%{$q}%");
            });
        }

        // Price range filter
        $priceExpr = ($pCols['offer_price'] && $pCols['regular_price'])
            ? "COALESCE(NULLIF({$pCols['offer_price']}, 0), {$pCols['regular_price']})"
            : ($pCols['regular_price'] ?: '0');

        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        if ($pCols['regular_price']) {
            if ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice)) {
                $query->whereRaw("{$priceExpr} >= ?", [(float) $minPrice]);
            }
            if ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice)) {
                $query->whereRaw("{$priceExpr} <= ?", [(float) $maxPrice]);
            }
        }

        // In-stock only
        if ($request->boolean('in_stock') && $pCols['in_stock']) {
            $query->where($pCols['in_stock'], '>', 0);
        }

        // On-sale only
        if ($request->boolean('on_sale') && $pCols['offer_price'] && $pCols['regular_price']) {
            $query->whereNotNull($pCols['offer_price'])
                  ->where($pCols['offer_price'], '>', 0)
                  ->whereColumn($pCols['offer_price'], '<', $pCols['regular_price']);
        }

        // Sorting
        $sort = (string) $request->query('sort', 'latest');
        match ($sort) {
            'price_asc' => $pCols['regular_price'] ? $query->orderByRaw("{$priceExpr} ASC") : $query->latest(),
            'price_desc' => $pCols['regular_price'] ? $query->orderByRaw("{$priceExpr} DESC") : $query->latest(),
            'name_asc' => $pCols['title'] ? $query->orderBy($pCols['title'], 'asc') : $query->latest(),
            'name_desc' => $pCols['title'] ? $query->orderBy($pCols['title'], 'desc') : $query->latest(),
            default => $query->latest(),
        };

        $perPage = in_array((int) $request->query('per_page', 12), [8, 12, 16, 24]) ? (int) $request->query('per_page', 12) : 12;
        $paginator = $query->paginate($perPage)->withQueryString();
        $items = collect($paginator->items())->map(fn ($p) => $this->normalizeProduct($p, $pCols, $catMap))->values();

        // Global max price for slider reference
        $globalMaxPrice = ($pCols['regular_price'] && Schema::hasTable('products'))
            ? (float) (Product::max($pCols['regular_price']) ?: 500)
            : 500;

        return [
            'seoSlug' => $seoSlug,
            'defaultView' => $request->query('view', $defaultView),
            'categories' => $categories,
            'products' => $items,
            'paginator' => $paginator,
            'totalProducts' => $paginator->total(),
            'globalMaxPrice' => max(100, ceil($globalMaxPrice / 10) * 10),
            'filters' => [
                'q' => $q,
                'category' => $selectedCategory,
                'min_price' => $minPrice ?? '',
                'max_price' => $maxPrice ?? '',
                'in_stock' => $request->boolean('in_stock'),
                'on_sale' => $request->boolean('on_sale'),
                'sort' => $sort,
                'per_page' => $perPage,
            ],
        ];
    }

        public function index()
    {
        $pCols = $this->detectProductCols();
        $cCols = $this->detectCategoryCols();

        $rawCategories = Schema::hasTable('categories') ? Category::orderBy('id')->get() : collect();
        $catMap = [];
        $catCounts = [];
        if ($pCols['category_id'] && Schema::hasTable('products')) {
            $catCounts = Product::selectRaw("{$pCols['category_id']} as cid, COUNT(*) as total")
                ->groupBy($pCols['category_id'])
                ->pluck('total', 'cid')
                ->toArray();
        }

        $catIcons = [
            '/frontend/assets/cat-fruit.png',
            '/frontend/assets/cat-veg.png',
            '/frontend/assets/cat-meat.png',
            '/frontend/assets/cat-snacks.png',
            '/frontend/assets/cat-drinks.png',
            '/frontend/assets/cat-fish.png',
        ];

        $categories = $rawCategories->values()->map(function ($cat, $idx) use ($cCols, $catCounts, $catIcons, &$catMap) {
            $name = $cCols['name'] ? trim((string) $cat->{$cCols['name']}) : 'Category #' . $cat->id;
            $sub = $cCols['sub'] ? trim((string) ($cat->{$cCols['sub']} ?? '')) : '';
            $label = $sub !== '' ? "{$name} › {$sub}" : $name;
            $catMap[$cat->id] = $label;
            return [
                'id' => $cat->id,
                'name' => $name,
                'full_name' => $label,
                'slug' => $cCols['slug'] && !empty($cat->{$cCols['slug']}) ? (string) $cat->{$cCols['slug']} : (string) $cat->id,
                'count' => (int) ($catCounts[$cat->id] ?? 0),
                'icon' => $catIcons[$idx % count($catIcons)],
            ];
        })->values();

        $rawProducts = collect();
        if (Schema::hasTable('products')) {
            $q = Product::query();
            if ($pCols['is_active']) {
                $q->where(function ($sub) use ($pCols) {
                    $sub->whereIn($pCols['is_active'], [1, '1', 'active', 'published', true])
                        ->orWhereNull($pCols['is_active']);
                });
            }
            $rawProducts = $q->latest()->limit(24)->get();
        }

        $products = $rawProducts->map(fn ($p) => $this->normalizeProduct($p, $pCols, $catMap))->values();
        $saleProducts = $products->filter(fn ($p) => $p['discount_percent'] > 0)->values();
        if ($saleProducts->isEmpty()) {
            $saleProducts = $products->take(4)->values();
        }

        return view('frontend.index', [
            'seoSlug' => 'home',
            'categories' => $categories,
            'products' => $products,
            'saleProducts' => $saleProducts,
            'pageSettings' => class_exists(\App\Models\SitePageSetting::class)
                ? \App\Models\SitePageSetting::current()
                : null,
        ]);
    }

    public function shop1(Request $request)
    {
        $data = $this->buildShopData($request, 'shop', 'grid');
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'products' => $data['products'],
                'total' => $data['totalProducts'],
                'current_page' => $data['paginator']->currentPage(),
                'last_page' => $data['paginator']->lastPage(),
                'from' => $data['paginator']->firstItem() ?? 0,
                'to' => $data['paginator']->lastItem() ?? 0,
            ]);
        }
        return view('frontend.shop1', $data);
    }

    public function shop2(Request $request)
    {
        $data = $this->buildShopData($request, 'shop-2', 'grid');
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'products' => $data['products'],
                'total' => $data['totalProducts'],
                'current_page' => $data['paginator']->currentPage(),
                'last_page' => $data['paginator']->lastPage(),
                'from' => $data['paginator']->firstItem() ?? 0,
                'to' => $data['paginator']->lastItem() ?? 0,
            ]);
        }
        return view('frontend.shop2', $data);
    }

    public function product(?string $slug = null)
    {
        $pCols = $this->detectProductCols();
        $product = null;
        if (Schema::hasTable('products')) {
            if ($slug) {
                $product = ($pCols['slug'] ? Product::where($pCols['slug'], $slug)->first() : null)
                    ?? (is_numeric($slug) ? Product::find($slug) : null);
            }
            $product = $product ?? Product::latest()->first();
        }
        return view('frontend.product1', [
            'seoSlug' => 'product',
            'product' => $product,
            'categories' => Schema::hasTable('categories') ? Category::latest()->get() : collect(),
            'products' => Schema::hasTable('products') ? Product::latest()->get() : collect(),
        ]);
    }

    public function cart()
    {
        return view('frontend.cart', ['seoSlug' => 'cart']);
    }

    public function checkout()
    {
        return view('frontend.checkout', ['seoSlug' => 'checkout']);
    }

    public function wishlist()
    {
        return view('frontend.wishlist', ['seoSlug' => 'wishlist']);
    }

    public function liveSearch(Request $request)
    {
        $data = $this->buildShopData($request, 'search', 'grid');
        $q = trim((string) $request->query('q', ''));

        $matchedCats = $data['categories']->filter(fn ($c) => $q === '' || str_contains(strtolower($c['name']), strtolower($q)))
            ->take(6)
            ->map(fn ($c) => ['name' => $c['name'], 'url' => route('frontend.shop', ['category' => $c['id']])])
            ->values();

        $sitePages = collect([
            ['title' => 'Home', 'kw' => 'home main landing', 'url' => route('frontend.home')],
            ['title' => 'Shop All Products', 'kw' => 'shop store products catalog', 'url' => route('frontend.shop')],
            ['title' => 'Shopping Cart', 'kw' => 'cart bag basket', 'url' => route('frontend.cart')],
            ['title' => 'Checkout', 'kw' => 'checkout pay order', 'url' => route('frontend.checkout')],
            ['title' => 'Wishlist', 'kw' => 'wishlist saved favorites', 'url' => route('frontend.wishlist')],
            ['title' => 'Blog & Articles', 'kw' => 'blog articles news recipes tips organic', 'url' => route('frontend.blog')],
            ['title' => 'About Us', 'kw' => 'about us story team company', 'url' => route('frontend.about')],
            ['title' => 'Contact Us', 'kw' => 'contact support phone email address', 'url' => route('frontend.contact')],
        ])->filter(fn ($pg) => $q === '' || str_contains(strtolower($pg['title'] . ' ' . $pg['kw']), strtolower($q)))
          ->map(fn ($pg) => ['title' => $pg['title'], 'url' => $pg['url']])
          ->values();

        return response()->json([
            'query' => $q,
            'products' => $data['products']->take(8)->map(fn ($p) => [
                'title' => $p['title'],
                'price' => $p['price_formatted'],
                'regular_price' => $p['regular_formatted'],
                'image' => $p['image'],
                'url' => $p['url'],
            ])->values(),
            'categories' => $matchedCats,
            'pages' => $sitePages,
        ]);
    }

    public function search(Request $request)
    {
        return redirect()->route('frontend.shop', ['q' => $request->query('q', '')]);
    }

        public function about()
    {
        $pCols = $this->detectProductCols();
        $cCols = $this->detectCategoryCols();

        $rawCategories = Schema::hasTable('categories') ? Category::orderBy('id')->get() : collect();
        $catMap = [];
        $catCounts = [];
        if ($pCols['category_id'] && Schema::hasTable('products')) {
            $catCounts = Product::selectRaw("{$pCols['category_id']} as cid, COUNT(*) as total")
                ->groupBy($pCols['category_id'])
                ->pluck('total', 'cid')
                ->toArray();
        }

        $categories = $rawCategories->map(function ($cat) use ($cCols, $catCounts, &$catMap) {
            $name = $cCols['name'] ? trim((string) $cat->{$cCols['name']}) : 'Category #' . $cat->id;
            $sub = $cCols['sub'] ? trim((string) ($cat->{$cCols['sub']} ?? '')) : '';
            $label = $sub !== '' ? "{$name} › {$sub}" : $name;
            $catMap[$cat->id] = $label;
            return [
                'id' => $cat->id,
                'name' => $name,
                'full_name' => $label,
                'count' => (int) ($catCounts[$cat->id] ?? 0),
            ];
        })->values();

        $allProducts = collect();
        if (Schema::hasTable('products')) {
            $q = Product::query();
            if ($pCols['is_active']) {
                $q->where(function ($sub) use ($pCols) {
                    $sub->whereIn($pCols['is_active'], [1, '1', 'active', 'published', true])
                        ->orWhereNull($pCols['is_active']);
                });
            }
            $allProducts = $q->latest()->limit(8)->get()->map(fn ($p) => $this->normalizeProduct($p, $pCols, $catMap))->values();
        }

        return view('frontend.about', [
            'seoSlug' => 'about',
            'pageSettings' => \App\Models\SitePageSetting::current(),
            'categories' => $categories,
            'featuredProducts' => $allProducts->take(4)->values(),
            'liveCounts' => [
                'products' => Schema::hasTable('products') ? Product::count() : 0,
                'categories' => Schema::hasTable('categories') ? Category::count() : 0,
                'on_sale' => $allProducts->where('discount_percent', '>', 0)->count(),
            ],
        ]);
    }

    public function contact()
    {
        return view('frontend.contact', [
            'seoSlug' => 'contact',
            'pageSettings' => \App\Models\SitePageSetting::current(),
        ]);
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:3000',
        ]);

        \App\Models\ContactMessage::create($data);

        return redirect()->route('frontend.contact')
            ->with('contact_success', 'Thank you! Your message has been received and our team will get back to you soon.');
    }

    public function blog(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $cat = trim((string) $request->query('category', ''));
        $tag = trim((string) $request->query('tag', ''));
        $sort = (string) $request->query('sort', 'latest');

        $query = \App\Models\BlogPost::where('is_published', true);
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%");
            });
        }
        if ($cat !== '') {
            $query->where('category', $cat);
        }
        if ($tag !== '') {
            $query->where('tags', 'like', "%{$tag}%");
        }

        match ($sort) {
            'popular' => $query->orderByDesc('views_count')->latest('published_at'),
            'oldest' => $query->oldest('published_at')->oldest('id'),
            default => $query->latest('published_at')->latest('id'),
        };

        $paginator = $query->paginate(6)->withQueryString();
        $posts = collect($paginator->items())->map(fn ($p) => $p->toCardArray())->values();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'posts' => $posts,
                'total' => $paginator->total(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ]);
        }

        $allPublished = \App\Models\BlogPost::where('is_published', true)->get();
        $categories = $allPublished->groupBy('category')->map->count()->sortDesc();
        $allTags = $allPublished->flatMap(fn ($p) => $p->tags ?? [])->unique()->values()->take(14);
        $recentPosts = $allPublished->sortByDesc('published_at')->take(4)->map->toCardArray()->values();

        return view('frontend.blog', [
            'seoSlug' => 'blog',
            'posts' => $posts,
            'paginator' => $paginator,
            'totalAll' => $allPublished->count(),
            'categories' => $categories,
            'allTags' => $allTags,
            'recentPosts' => $recentPosts,
            'filters' => ['q' => $q, 'category' => $cat, 'tag' => $tag, 'sort' => $sort],
        ]);
    }

    public function blogShow(string $slug)
    {
        $post = \App\Models\BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $post->increment('views_count');

        $relatedPosts = \App\Models\BlogPost::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(4)
            ->get()
            ->map->toCardArray()
            ->values();

        return view('frontend.blog-show', [
            'seoSlug' => 'blog/' . $post->slug,
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}

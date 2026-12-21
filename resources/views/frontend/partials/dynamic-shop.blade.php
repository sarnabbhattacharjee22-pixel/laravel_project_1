<style>
    .dshop-banner {
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.72), rgba(0, 0, 0, 0.35)),
                    url('{{ asset("frontend/assets/bg-breadcrumb.jpg") }}') center/cover no-repeat;
        padding: 44px 20px;
        color: #fff;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
    }
    .dshop-banner-inner { max-width: 1320px; margin: 0 auto; display: flex; align-items: center; gap: 10px; font-size: 15px; }
    .dshop-banner-inner a { color: #cccccc; text-decoration: none; }
    .dshop-banner-inner a:hover { color: #00b207; }
    .dshop-banner-inner .cur { color: #00b207; font-weight: 500; }

    .dshop-wrap { max-width: 1320px; margin: 0 auto; padding: 36px 20px 76px; font-family: 'Poppins', system-ui, -apple-system, sans-serif; color: #1a1a1a; }
    .dshop-layout { display: grid; grid-template-columns: 290px 1fr; gap: 28px; align-items: start; }
    @media (max-width: 991px) { .dshop-layout { grid-template-columns: 1fr; } }

    .dshop-sidebar { display: flex; flex-direction: column; gap: 20px; }
    .dshop-filter-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; padding: 20px; }
    .dshop-filter-group { padding-bottom: 18px; margin-bottom: 18px; border-bottom: 1px solid #eeeeee; }
    .dshop-filter-group:last-of-type { border-bottom: none; margin-bottom: 14px; padding-bottom: 0; }
    .dshop-filter-title { font-size: 16px; font-weight: 600; color: #1a1a1a; margin: 0 0 12px; }

    .dshop-input {
        width: 100%; border: 1.5px solid #d1d5db !important; border-radius: 6px !important;
        padding: 9px 12px !important; font-size: 13.5px; color: #1a1a1a; background: #fff !important;
        outline: none !important; box-sizing: border-box; transition: border-color .15s, box-shadow .15s;
    }
    .dshop-input:focus { border-color: #00b207 !important; box-shadow: 0 0 0 3px rgba(0,178,7,0.14) !important; }

    .dshop-cat-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; max-height: 250px; overflow-y: auto; }
    .dshop-cat-item label { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 14px; color: #333; cursor: pointer; padding: 5px 8px; border-radius: 6px; transition: background .15s; }
    .dshop-cat-item label:hover { background: #f2fbf2; color: #00b207; }
    .dshop-cat-item input[type="radio"] { accent-color: #00b207; width: 16px; height: 16px; margin-right: 6px; cursor: pointer; }
    .dshop-cat-count { font-size: 12px; color: #666; background: #f3f4f6; padding: 1px 8px; border-radius: 999px; }

    .dshop-price-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .dshop-tags { display: flex; flex-wrap: wrap; gap: 8px; }
    .dshop-tag-pill { border: none; background: #f2f2f2; color: #1a1a1a; font-size: 13px; padding: 6px 14px; border-radius: 999px; cursor: pointer; transition: all .15s; }
    .dshop-tag-pill:hover, .dshop-tag-pill.active { background: #00b207; color: #fff; }

    .dshop-btn-primary { width: 100%; background: #00b207; color: #fff; border: none; border-radius: 999px; padding: 11px 18px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .15s; }
    .dshop-btn-primary:hover { background: #009406; }
    .dshop-btn-reset { width: 100%; background: #f3f4f6; color: #374151; border: none; border-radius: 999px; padding: 9px 16px; font-weight: 500; font-size: 13px; cursor: pointer; margin-top: 8px; }
    .dshop-btn-reset:hover { background: #e5e7eb; }

    .dshop-promo-box { position: relative; border-radius: 10px; overflow: hidden; text-align: center; background: #f5f5f5; border: 1px solid #e6e6e6; }
    .dshop-promo-box img { width: 100%; height: 260px; object-fit: cover; display: block; }
    .dshop-promo-overlay { position: absolute; inset: 0; padding: 24px 18px; display: flex; flex-direction: column; align-items: center; background: linear-gradient(180deg, rgba(255,255,255,.92) 0%, rgba(255,255,255,.15) 65%); }

    .dshop-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; padding: 12px 18px; margin-bottom: 22px; }
    .dshop-toolbar-right { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .dshop-select { border: 1.5px solid #d1d5db; border-radius: 6px; padding: 7px 12px; font-size: 13.5px; background: #fff; color: #1a1a1a; outline: none; cursor: pointer; }
    .dshop-select:focus { border-color: #00b207; }
    .dshop-view-btn { border: 1.5px solid #d1d5db; background: #fff; color: #4b5563; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; }
    .dshop-view-btn.active { border-color: #00b207; background: #00b207; color: #fff; }

    .dshop-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; }
    @media (max-width: 1199px) { .dshop-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575px) { .dshop-grid { grid-template-columns: 1fr; } }
    .dshop-grid.list-mode { grid-template-columns: 1fr; }

    .dshop-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; position: relative; transition: border-color .2s, box-shadow .2s; }
    .dshop-card:hover { border-color: #00b207; box-shadow: 0 8px 24px rgba(0, 178, 7, 0.14); }
    .dshop-grid.list-mode .dshop-card { flex-direction: row; align-items: center; }
    @media (max-width: 640px) { .dshop-grid.list-mode .dshop-card { flex-direction: column; align-items: stretch; } }

    .dshop-badge { position: absolute; top: 14px; left: 14px; z-index: 2; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 500; color: #fff; }
    .dshop-badge-sale { background: #ea4b48; }
    .dshop-badge-out { background: #1a1a1a; }

    .dshop-actions-float { position: absolute; top: 14px; right: 14px; z-index: 2; display: flex; flex-direction: column; gap: 6px; }
    .dshop-icon-btn { width: 36px; height: 36px; border-radius: 50%; border: 1px solid #f2f2f2; background: #fff; color: #1a1a1a; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 15px; transition: all .15s; box-shadow: 0 2px 6px rgba(0,0,0,.05); }
    .dshop-icon-btn:hover, .dshop-icon-btn.wish-active { background: #00b207; color: #fff; border-color: #00b207; }

    .dshop-thumb-link { display: flex; align-items: center; justify-content: center; padding: 18px; background: #fff; height: 225px; }
    .dshop-grid.list-mode .dshop-thumb-link { width: 230px; flex-shrink: 0; height: 190px; }
    .dshop-thumb-link img { max-width: 100%; max-height: 100%; object-fit: contain; transition: transform .25s ease; }
    .dshop-card:hover .dshop-thumb-link img { transform: scale(1.04); }

    .dshop-card-body { padding: 14px 16px 16px; display: flex; flex-direction: column; flex: 1; }
    .dshop-grid.list-mode .dshop-card-body { border-left: 1px solid #f2f2f2; padding: 18px 22px; }
    .dshop-cat-tag { font-size: 12px; color: #00b207; font-weight: 500; margin-bottom: 3px; }
    .dshop-title { font-size: 15px; font-weight: 500; color: #4d4d4d; text-decoration: none; margin-bottom: 4px; line-height: 1.4; }
    .dshop-card:hover .dshop-title { color: #00b207; }
    .dshop-stars { color: #ff8a00; font-size: 13px; letter-spacing: 1px; margin-bottom: 6px; }
    .dshop-desc { font-size: 13px; color: #666; margin: 0 0 12px; display: none; }
    .dshop-grid.list-mode .dshop-desc { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .dshop-card-foot { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .dshop-price { font-size: 16px; font-weight: 600; color: #1a1a1a; }
    .dshop-old-price { font-size: 14px; color: #999; text-decoration: line-through; margin-left: 5px; font-weight: 400; }
    .dshop-bag-btn { width: 40px; height: 40px; border-radius: 50%; border: none; background: #f2f2f2; color: #1a1a1a; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 17px; transition: all .15s; flex-shrink: 0; }
    .dshop-card:hover .dshop-bag-btn:not(:disabled), .dshop-bag-btn:hover:not(:disabled) { background: #00b207; color: #fff; }
    .dshop-bag-btn:disabled { opacity: 0.45; cursor: not-allowed; }

    .dshop-pagination { display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 36px; flex-wrap: wrap; }
    .dshop-page-btn { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e6e6e6; background: #fff; color: #666; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
    .dshop-page-btn.active { background: #00b207; border-color: #00b207; color: #fff; }
    .dshop-page-btn:hover:not(.active) { border-color: #00b207; color: #00b207; }

    .dshop-empty { text-align: center; padding: 56px 24px; background: #fff; border: 1.5px dashed #d1d5db; border-radius: 12px; }
    .dshop-loading { opacity: 0.45; pointer-events: none; transition: opacity .15s; }

    #dshopQuickModal { position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 99999; display: none; align-items: center; justify-content: center; padding: 16px; }
    #dshopQuickModal.open { display: flex; }
    .dshop-modal-card { background: #fff; border-radius: 14px; max-width: 720px; width: 100%; padding: 26px; display: grid; grid-template-columns: 260px 1fr; gap: 24px; position: relative; }
    @media (max-width: 680px) { .dshop-modal-card { grid-template-columns: 1fr; } }
    .dshop-modal-close { position: absolute; top: 12px; right: 14px; border: none; background: #f3f4f6; width: 32px; height: 32px; border-radius: 50%; font-size: 18px; cursor: pointer; }
    #dshopToast { position: fixed; bottom: 24px; right: 24px; z-index: 999999; background: #111827; color: #fff; padding: 12px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 500; box-shadow: 0 10px 25px rgba(0,0,0,.22); display: none; }
</style>

{{-- ECOBAZAR BREADCRUMB BANNER --}}
<div class="dshop-banner">
    <div class="dshop-banner-inner">
        <a href="{{ route('frontend.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span class="cur">Shop</span>
    </div>
</div>

<section class="dshop-wrap" id="dynamicShopApp"
    data-endpoint="{{ request()->url() }}"
    data-default-view="{{ $defaultView ?? 'grid' }}">

    <div class="dshop-layout">
        {{-- LEFT SIDEBAR --}}
        <aside class="dshop-sidebar">
            <div class="dshop-filter-card">
                <form id="dshopFilterForm" method="GET" action="{{ request()->url() }}">
                    <div class="dshop-filter-group">
                        <h4 class="dshop-filter-title">Search Products</h4>
                        <input type="text" name="q" id="f_q" class="dshop-input"
                               value="{{ $filters['q'] ?? '' }}" placeholder="Search by name or details...">
                    </div>

                    <div class="dshop-filter-group">
                        <h4 class="dshop-filter-title">All Categories</h4>
                        <ul class="dshop-cat-list">
                            <li class="dshop-cat-item">
                                <label>
                                    <span>
                                        <input type="radio" name="category" value="" @checked(($filters['category'] ?? '') === '')>
                                        All Categories
                                    </span>
                                    <span class="dshop-cat-count">{{ $categories->sum('count') }}</span>
                                </label>
                            </li>
                            @foreach($categories as $cat)
                                <li class="dshop-cat-item">
                                    <label>
                                        <span>
                                            <input type="radio" name="category" value="{{ $cat['id'] }}"
                                                @checked((string) ($filters['category'] ?? '') === (string) $cat['id'])>
                                            {{ $cat['name'] }}
                                        </span>
                                        <span class="dshop-cat-count">{{ $cat['count'] }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="dshop-filter-group">
                        <h4 class="dshop-filter-title">Price Range ($)</h4>
                        <div class="dshop-price-inputs">
                            <input type="number" step="0.01" min="0" name="min_price" id="f_min" class="dshop-input"
                                   value="{{ $filters['min_price'] ?? '' }}" placeholder="Min $">
                            <input type="number" step="0.01" min="0" name="max_price" id="f_max" class="dshop-input"
                                   value="{{ $filters['max_price'] ?? '' }}" placeholder="Max ${{ $globalMaxPrice ?? 500 }}">
                        </div>
                    </div>

                    <div class="dshop-filter-group">
                        <h4 class="dshop-filter-title">Availability &amp; Deals</h4>
                        <label style="display:flex;align-items:center;gap:8px;font-size:14px;margin-bottom:8px;cursor:pointer;">
                            <input type="checkbox" name="in_stock" value="1" style="accent-color:#00b207;width:16px;height:16px;" @checked($filters['in_stock'] ?? false)>
                            In Stock Only
                        </label>
                        <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;">
                            <input type="checkbox" name="on_sale" value="1" style="accent-color:#00b207;width:16px;height:16px;" @checked($filters['on_sale'] ?? false)>
                            On Sale / Offer Price
                        </label>
                    </div>

                    <div class="dshop-filter-group">
                        <h4 class="dshop-filter-title">Popular Tags</h4>
                        <div class="dshop-tags">
                            @foreach(['Organic', 'Apple', 'Cabbage', 'Tomato', 'Mango', 'Fresh'] as $tag)
                                <button type="button" class="dshop-tag-pill" data-tag="{{ $tag }}">{{ $tag }}</button>
                            @endforeach
                        </div>
                    </div>

                    <input type="hidden" name="sort" id="f_sort_hidden" value="{{ $filters['sort'] ?? 'latest' }}">
                    <input type="hidden" name="per_page" id="f_per_hidden" value="{{ $filters['per_page'] ?? 12 }}">
                    <input type="hidden" name="page" id="f_page_hidden" value="{{ $paginator->currentPage() }}">

                    <button type="submit" class="dshop-btn-primary">Apply Filters</button>
                    <button type="button" id="dshopResetBtn" class="dshop-btn-reset">Reset All Filters</button>
                </form>
            </div>

            {{-- ECOBAZAR DISCOUNT BANNER --}}
            <div class="dshop-promo-box">
                <img src="{{ asset('frontend/assets/ad-discount.png') }}" alt="Discount Offer">
                <div class="dshop-promo-overlay">
                    <div style="font-size:28px;font-weight:700;color:#ff8a00;line-height:1.1;">79% <span style="font-size:20px;color:#1a1a1a;">Discount</span></div>
                    <p style="font-size:13.5px;color:#4d4d4d;margin:6px 0 12px;">on your first order</p>
                    <button type="button" onclick="document.querySelector('input[name=on_sale]').checked=true;document.getElementById('dshopFilterForm').dispatchEvent(new Event('submit'));"
                            style="background:none;border:none;color:#00b207;font-weight:600;font-size:14px;cursor:pointer;">
                        Shop Sale Now &rarr;
                    </button>
                </div>
            </div>
        </aside>

        {{-- MAIN CATALOG AREA --}}
        <div>
            <div class="dshop-toolbar">
                <div style="font-size:14px;color:#4b5563;">
                    <strong id="dshopCountText" style="color:#1a1a1a;">{{ $totalProducts }}</strong> Results Found
                </div>
                <div class="dshop-toolbar-right">
                    <select id="dshopSortSelect" class="dshop-select" aria-label="Sort products">
                        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Sort by: Latest</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: High to Low</option>
                        <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>Name: A to Z</option>
                        <option value="name_desc" @selected(($filters['sort'] ?? '') === 'name_desc')>Name: Z to A</option>
                    </select>
                    <select id="dshopPerPageSelect" class="dshop-select" aria-label="Products per page">
                        @foreach([8, 12, 16, 24] as $pp)
                            <option value="{{ $pp }}" @selected(($filters['per_page'] ?? 12) == $pp)>Show: {{ $pp }}</option>
                        @endforeach
                    </select>
                    <div style="display:flex;gap:4px;">
                        <button type="button" class="dshop-view-btn {{ ($defaultView ?? 'grid') === 'grid' ? 'active' : '' }}" data-view="grid">Grid</button>
                        <button type="button" class="dshop-view-btn {{ ($defaultView ?? 'grid') === 'list' ? 'active' : '' }}" data-view="list">List</button>
                    </div>
                </div>
            </div>

            <div id="dshopGrid" class="dshop-grid {{ ($defaultView ?? 'grid') === 'list' ? 'list-mode' : '' }}"></div>
            <div id="dshopPagination" class="dshop-pagination"></div>
        </div>
    </div>
</section>

{{-- QUICK VIEW MODAL --}}
<div id="dshopQuickModal" role="dialog" aria-modal="true">
    <div class="dshop-modal-card">
        <button type="button" class="dshop-modal-close" id="dshopModalClose">&times;</button>
        <div style="display:flex;align-items:center;justify-content:center;background:#f9fafb;border-radius:10px;padding:16px;">
            <img id="qmImg" src="" alt="" style="max-width:100%;max-height:240px;object-fit:contain;">
        </div>
        <div style="display:flex;flex-direction:column;">
            <span id="qmCat" class="dshop-cat-tag"></span>
            <h3 id="qmTitle" style="font-size:20px;font-weight:700;margin:0 0 8px;"></h3>
            <div style="margin-bottom:12px;">
                <span id="qmPrice" class="dshop-price" style="font-size:20px;color:#00b207;"></span>
                <span id="qmOldPrice" class="dshop-old-price"></span>
            </div>
            <p id="qmDesc" style="font-size:13.5px;color:#555;line-height:1.55;margin-bottom:18px;"></p>
            <div style="margin-top:auto;display:flex;gap:10px;">
                <button type="button" id="qmAddCart" class="dshop-btn-primary" style="flex:1;">Add to Cart</button>
                <a id="qmFullLink" href="#" style="padding:10px 16px;border-radius:999px;border:1.5px solid #00b207;color:#00b207;text-decoration:none;font-weight:600;font-size:13.5px;white-space:nowrap;">Full Details</a>
            </div>
        </div>
    </div>
</div>

<div id="dshopToast"></div>

<script>
(function () {
    const app = document.getElementById('dynamicShopApp');
    if (!app) return;

    const endpoint = app.dataset.endpoint;
    const grid = document.getElementById('dshopGrid');
    const pagBox = document.getElementById('dshopPagination');
    const countText = document.getElementById('dshopCountText');
    const form = document.getElementById('dshopFilterForm');
    const sortSel = document.getElementById('dshopSortSelect');
    const perSel = document.getElementById('dshopPerPageSelect');
    const modal = document.getElementById('dshopQuickModal');
    const toast = document.getElementById('dshopToast');

    let currentProducts = @json($products);
    let currentMeta = {
        total: {{ $totalProducts }},
        current_page: {{ $paginator->currentPage() }},
        last_page: {{ $paginator->lastPage() }},
    };

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function showToast(msg) {
        toast.textContent = msg;
        toast.style.display = 'block';
        clearTimeout(showToast._t);
        showToast._t = setTimeout(() => { toast.style.display = 'none'; }, 2400);
    }

    function getStore(key) {
        try { return JSON.parse(localStorage.getItem(key) || '[]'); } catch { return []; }
    }
    function setStore(key, val) {
        localStorage.setItem(key, JSON.stringify(val));
        window.dispatchEvent(new Event('storage'));
    }

    function addProductToCart(p) {
        if (typeof window.addToCart === 'function') {
            try { window.addToCart({ id: p.id, name: p.title, price: p.effective_price, image: p.image, qty: 1 }); } catch {}
        }
        const cart = getStore('cart');
        const idx = cart.findIndex(i => String(i.id) === String(p.id) || i.name === p.title);
        if (idx >= 0) {
            cart[idx].qty = (cart[idx].qty || cart[idx].quantity || 1) + 1;
            cart[idx].quantity = cart[idx].qty;
        } else {
            cart.push({ id: p.id, name: p.title, price: p.effective_price, image: p.image, qty: 1, quantity: 1 });
        }
        setStore('cart', cart);
        showToast('Added "' + p.title + '" to cart');
    }

    function toggleProductWishlist(p, btn) {
        const list = getStore('wishlist');
        const idx = list.findIndex(i => String(i.id) === String(p.id) || i.name === p.title);
        if (idx >= 0) {
            list.splice(idx, 1);
            if (btn) btn.classList.remove('wish-active');
            showToast('Removed "' + p.title + '" from wishlist');
        } else {
            list.push({ id: p.id, name: p.title, price: p.effective_price, image: p.image, in_stock: p.in_stock });
            if (btn) btn.classList.add('wish-active');
            showToast('Saved "' + p.title + '" to wishlist');
        }
        setStore('wishlist', list);
    }

    function openQuickView(p) {
        document.getElementById('qmImg').src = p.image;
        document.getElementById('qmCat').textContent = p.category_name;
        document.getElementById('qmTitle').textContent = p.title;
        document.getElementById('qmPrice').textContent = p.price_formatted;
        document.getElementById('qmOldPrice').textContent = p.regular_formatted || '';
        document.getElementById('qmDesc').textContent = p.details || 'Fresh, quality-checked organic product.';
        document.getElementById('qmFullLink').href = p.url;
        const addBtn = document.getElementById('qmAddCart');
        addBtn.disabled = !p.in_stock;
        addBtn.textContent = p.in_stock ? 'Add to Cart' : 'Out of Stock';
        addBtn.onclick = () => { addProductToCart(p); modal.classList.remove('open'); };
        modal.classList.add('open');
    }

    function renderGrid(products) {
        const wishlist = getStore('wishlist');
        if (!products.length) {
            grid.innerHTML = `<div class="dshop-empty" style="grid-column:1/-1;">
                <h3 style="margin:0 0 8px;font-size:18px;">No products found</h3>
                <p style="color:#6b7280;margin:0 0 16px;font-size:14px;">Try adjusting or clearing your active filters.</p>
                <button type="button" onclick="document.getElementById('dshopResetBtn').click()" class="dshop-btn-primary" style="width:auto;padding:10px 24px;">Clear Filters</button>
            </div>`;
            return;
        }

        grid.innerHTML = products.map((p, i) => {
            const wished = wishlist.some(w => String(w.id) === String(p.id) || w.name === p.title);
            const badge = !p.in_stock
                ? `<span class="dshop-badge dshop-badge-out">Out of Stock</span>`
                : (p.discount_percent > 0 ? `<span class="dshop-badge dshop-badge-sale">Sale ${p.discount_percent}%</span>` : '');

            return `<article class="dshop-card" data-idx="${i}">
                ${badge}
                <div class="dshop-actions-float">
                    <button type="button" class="dshop-icon-btn js-wish ${wished ? 'wish-active' : ''}" title="Wishlist">&#9825;</button>
                    <button type="button" class="dshop-icon-btn js-qv" title="Quick View">&#128065;</button>
                </div>
                <a class="dshop-thumb-link" href="${esc(p.url)}">
                    <img src="${esc(p.image)}" alt="${esc(p.title)}" loading="lazy">
                </a>
                <div class="dshop-card-body">
                    <div class="dshop-cat-tag">${esc(p.category_name)}</div>
                    <a class="dshop-title" href="${esc(p.url)}">${esc(p.title)}</a>
                    <div class="dshop-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="dshop-desc">${esc(p.details)}</p>
                    <div class="dshop-card-foot">
                        <div>
                            <span class="dshop-price">${esc(p.price_formatted)}</span>
                            ${p.regular_formatted ? `<span class="dshop-old-price">${esc(p.regular_formatted)}</span>` : ''}
                        </div>
                        <button type="button" class="dshop-bag-btn js-cart" title="Add to Cart" ${p.in_stock ? '' : 'disabled'}>&#128722;</button>
                    </div>
                </div>
            </article>`;
        }).join('');

        grid.querySelectorAll('.dshop-card').forEach(card => {
            const p = products[Number(card.dataset.idx)];
            card.querySelector('.js-cart').addEventListener('click', () => addProductToCart(p));
            card.querySelector('.js-wish').addEventListener('click', (e) => toggleProductWishlist(p, e.currentTarget));
            card.querySelector('.js-qv').addEventListener('click', () => openQuickView(p));
        });
    }

    function renderPagination(meta) {
        if (meta.last_page <= 1) { pagBox.innerHTML = ''; return; }
        let html = '';
        if (meta.current_page > 1) html += `<button type="button" class="dshop-page-btn" data-page="${meta.current_page - 1}">&lsaquo;</button>`;
        for (let pg = 1; pg <= meta.last_page; pg++) {
            html += `<button type="button" class="dshop-page-btn ${pg === meta.current_page ? 'active' : ''}" data-page="${pg}">${pg}</button>`;
        }
        if (meta.current_page < meta.last_page) html += `<button type="button" class="dshop-page-btn" data-page="${meta.current_page + 1}">&rsaquo;</button>`;
        pagBox.innerHTML = html;
        pagBox.querySelectorAll('[data-page]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('f_page_hidden').value = btn.dataset.page;
                fetchShop(false);
                window.scrollTo({ top: app.offsetTop - 20, behavior: 'smooth' });
            });
        });
    }

    function fetchShop(resetPage = true) {
        if (resetPage) document.getElementById('f_page_hidden').value = 1;
        document.getElementById('f_sort_hidden').value = sortSel.value;
        document.getElementById('f_per_hidden').value = perSel.value;

        const params = new URLSearchParams(new FormData(form));
        for (const [k, v] of [...params.entries()]) {
            if (v === '' || (k === 'page' && v === '1')) params.delete(k);
        }

        const qs = params.toString();
        const url = endpoint + (qs ? '?' + qs : '');
        window.history.replaceState({}, '', url);

        grid.classList.add('dshop-loading');
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                currentProducts = data.products || [];
                currentMeta = data;
                countText.textContent = data.total ?? currentProducts.length;
                renderGrid(currentProducts);
                renderPagination(currentMeta);
            })
            .catch(() => showToast('Could not load products. Please refresh.'))
            .finally(() => grid.classList.remove('dshop-loading'));
    }

    form.addEventListener('submit', (e) => { e.preventDefault(); fetchShop(true); });
    form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => el.addEventListener('change', () => fetchShop(true)));
    sortSel.addEventListener('change', () => fetchShop(true));
    perSel.addEventListener('change', () => fetchShop(true));

    document.querySelectorAll('.dshop-tag-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            const qInp = document.getElementById('f_q');
            qInp.value = pill.dataset.tag;
            fetchShop(true);
        });
    });

    let searchDebounce;
    document.getElementById('f_q').addEventListener('input', () => {
        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(() => fetchShop(true), 280);
    });

    document.getElementById('dshopResetBtn').addEventListener('click', () => {
        form.reset();
        document.getElementById('f_q').value = '';
        document.getElementById('f_min').value = '';
        document.getElementById('f_max').value = '';
        const allRadio = form.querySelector('input[name="category"][value=""]');
        if (allRadio) allRadio.checked = true;
        form.querySelectorAll('input[type="checkbox"]').forEach(c => c.checked = false);
        sortSel.value = 'latest';
        perSel.value = '12';
        fetchShop(true);
    });

    document.querySelectorAll('.dshop-view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.dshop-view-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            grid.classList.toggle('list-mode', btn.dataset.view === 'list');
        });
    });

    document.getElementById('dshopModalClose').addEventListener('click', () => modal.classList.remove('open'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });

    renderGrid(currentProducts);
    renderPagination(currentMeta);
})();
</script>

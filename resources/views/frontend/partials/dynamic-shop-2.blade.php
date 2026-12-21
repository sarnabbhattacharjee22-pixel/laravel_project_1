<style>
    .dshop2-banner {
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.72), rgba(0, 0, 0, 0.35)),
                    url('{{ asset("frontend/assets/bg-breadcrumb.jpg") }}') center/cover no-repeat;
        padding: 40px 20px;
        color: #fff;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
    }
    .dshop2-banner-inner { max-width: 1320px; margin: 0 auto; display: flex; align-items: center; gap: 10px; font-size: 15px; }
    .dshop2-banner-inner a { color: #ccc; text-decoration: none; }
    .dshop2-banner-inner a:hover { color: #00b207; }
    .dshop2-banner-inner .cur { color: #00b207; font-weight: 500; }

    .dshop2-wrap { max-width: 1320px; margin: 0 auto; padding: 32px 20px 76px; font-family: 'Poppins', system-ui, -apple-system, sans-serif; color: #1a1a1a; }

    /* Promo Hero Banner */
    .dshop2-hero {
        position: relative; border-radius: 12px; overflow: hidden; margin-bottom: 28px;
        background: linear-gradient(95deg, rgba(0, 26, 2, 0.88) 0%, rgba(0, 26, 2, 0.55) 55%, rgba(0, 26, 2, 0.25) 100%),
                    url('{{ asset("frontend/assets/bg-sale-month.png") }}') center/cover no-repeat;
        padding: 36px 40px; color: #fff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;
    }
    .dshop2-hero-badge { display: inline-block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: #00b207; background: rgba(0, 178, 7, 0.16); padding: 4px 12px; border-radius: 999px; margin-bottom: 10px; }
    .dshop2-hero h1 { font-size: clamp(24px, 3.2vw, 36px); font-weight: 700; margin: 0 0 8px; line-height: 1.2; color: #fff; }
    .dshop2-hero p { margin: 0; color: #d1d5db; font-size: 14.5px; max-width: 520px; }
    .dshop2-hero-cta { background: #00b207; color: #fff; border: none; border-radius: 999px; padding: 12px 28px; font-weight: 600; font-size: 14px; cursor: pointer; white-space: nowrap; transition: background .15s; }
    .dshop2-hero-cta:hover { background: #009406; }

    /* Horizontal Top Filter Bar */
    .dshop2-bar {
        background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; padding: 14px 16px;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px;
    }
    .dshop2-bar-left, .dshop2-bar-right { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .dshop2-select, .dshop2-input {
        border: 1.5px solid #d1d5db !important; border-radius: 6px !important; padding: 8px 12px !important;
        font-size: 13.5px; background: #fff !important; color: #1a1a1a; outline: none !important;
        transition: border-color .15s, box-shadow .15s;
    }
    .dshop2-select:focus, .dshop2-input:focus { border-color: #00b207 !important; box-shadow: 0 0 0 3px rgba(0,178,7,0.14) !important; }
    .dshop2-input { min-width: 210px; }
    .dshop2-view-btn { border: 1.5px solid #d1d5db; background: #fff; color: #4b5563; padding: 7px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; }
    .dshop2-view-btn.active { border-color: #00b207; background: #00b207; color: #fff; }

    /* Active Filter Chips Strip */
    .dshop2-active-strip {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;
        padding: 10px 16px; border-top: 1px solid #ececec; border-bottom: 1px solid #ececec; margin-bottom: 24px; font-size: 13.5px;
    }
    .dshop2-chips { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .dshop2-chip { display: inline-flex; align-items: center; gap: 6px; background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 4px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 500; }
    .dshop2-chip button { border: none; background: none; color: #166534; font-weight: 700; cursor: pointer; padding: 0; line-height: 1; font-size: 14px; }
    .dshop2-clear-link { border: none; background: none; color: #ea4b48; font-weight: 600; font-size: 12.5px; cursor: pointer; text-decoration: underline; }

    /* 4-Column Dynamic Grid + List Mode */
    .dshop2-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }
    @media (max-width: 1199px) { .dshop2-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 820px)  { .dshop2-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 520px)  { .dshop2-grid { grid-template-columns: 1fr; } }
    .dshop2-grid.list-mode { grid-template-columns: 1fr; }

    .dshop2-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; position: relative; transition: border-color .2s, box-shadow .2s; }
    .dshop2-card:hover { border-color: #00b207; box-shadow: 0 8px 24px rgba(0, 178, 7, 0.14); }
    .dshop2-grid.list-mode .dshop2-card { flex-direction: row; align-items: center; }
    @media (max-width: 640px) { .dshop2-grid.list-mode .dshop2-card { flex-direction: column; align-items: stretch; } }

    .dshop2-badge { position: absolute; top: 12px; left: 12px; z-index: 2; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 500; color: #fff; }
    .dshop2-badge-sale { background: #ea4b48; }
    .dshop2-badge-out { background: #1a1a1a; }

    .dshop2-actions-float { position: absolute; top: 12px; right: 12px; z-index: 2; display: flex; flex-direction: column; gap: 6px; }
    .dshop2-icon-btn { width: 34px; height: 34px; border-radius: 50%; border: 1px solid #f2f2f2; background: #fff; color: #1a1a1a; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 14px; transition: all .15s; box-shadow: 0 2px 6px rgba(0,0,0,.05); }
    .dshop2-icon-btn:hover, .dshop2-icon-btn.wish-active { background: #00b207; color: #fff; border-color: #00b207; }

    .dshop2-thumb-link { display: flex; align-items: center; justify-content: center; padding: 18px; background: #fff; height: 215px; }
    .dshop2-grid.list-mode .dshop2-thumb-link { width: 220px; flex-shrink: 0; height: 185px; }
    .dshop2-thumb-link img { max-width: 100%; max-height: 100%; object-fit: contain; transition: transform .25s ease; }
    .dshop2-card:hover .dshop2-thumb-link img { transform: scale(1.04); }

    .dshop2-body { padding: 14px 16px 16px; display: flex; flex-direction: column; flex: 1; }
    .dshop2-grid.list-mode .dshop2-body { border-left: 1px solid #f2f2f2; padding: 18px 22px; }
    .dshop2-cat { font-size: 12px; color: #00b207; font-weight: 500; margin-bottom: 3px; }
    .dshop2-title { font-size: 15px; font-weight: 500; color: #4d4d4d; text-decoration: none; margin-bottom: 4px; line-height: 1.4; }
    .dshop2-card:hover .dshop2-title { color: #00b207; }
    .dshop2-stars { color: #ff8a00; font-size: 13px; letter-spacing: 1px; margin-bottom: 6px; }
    .dshop2-desc { font-size: 13px; color: #666; margin: 0 0 12px; display: none; }
    .dshop2-grid.list-mode .dshop2-desc { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .dshop2-foot { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .dshop2-price { font-size: 16px; font-weight: 600; color: #1a1a1a; }
    .dshop2-old { font-size: 13.5px; color: #999; text-decoration: line-through; margin-left: 5px; }
    .dshop2-bag { width: 40px; height: 40px; border-radius: 50%; border: none; background: #f2f2f2; color: #1a1a1a; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 17px; transition: all .15s; flex-shrink: 0; }
    .dshop2-card:hover .dshop2-bag:not(:disabled), .dshop2-bag:hover:not(:disabled) { background: #00b207; color: #fff; }
    .dshop2-bag:disabled { opacity: 0.45; cursor: not-allowed; }

    .dshop2-pag { display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 36px; flex-wrap: wrap; }
    .dshop2-pg-btn { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e6e6e6; background: #fff; color: #666; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
    .dshop2-pg-btn.active { background: #00b207; border-color: #00b207; color: #fff; }
    .dshop2-pg-btn:hover:not(.active) { border-color: #00b207; color: #00b207; }

    .dshop2-empty { text-align: center; padding: 56px 24px; background: #fff; border: 1.5px dashed #d1d5db; border-radius: 12px; }
    .dshop2-loading { opacity: 0.45; pointer-events: none; transition: opacity .15s; }

    #dshop2Modal { position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 99999; display: none; align-items: center; justify-content: center; padding: 16px; }
    #dshop2Modal.open { display: flex; }
    .dshop2-modal-card { background: #fff; border-radius: 14px; max-width: 720px; width: 100%; padding: 26px; display: grid; grid-template-columns: 260px 1fr; gap: 24px; position: relative; }
    @media (max-width: 680px) { .dshop2-modal-card { grid-template-columns: 1fr; } }
    .dshop2-modal-close { position: absolute; top: 12px; right: 14px; border: none; background: #f3f4f6; width: 32px; height: 32px; border-radius: 50%; font-size: 18px; cursor: pointer; }
    #dshop2Toast { position: fixed; bottom: 24px; right: 24px; z-index: 999999; background: #111827; color: #fff; padding: 12px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 500; box-shadow: 0 10px 25px rgba(0,0,0,.22); display: none; }
</style>

{{-- BREADCRUMB BANNER --}}
<div class="dshop2-banner">
    <div class="dshop2-banner-inner">
        <a href="{{ route('frontend.home') }}">Home</a>
        <span>&rsaquo;</span>
        <a href="{{ route('frontend.shop') }}">Shop</a>
        <span>&rsaquo;</span>
        <span class="cur">Full-Width Catalog</span>
    </div>
</div>

<section class="dshop2-wrap" id="dynamicShop2App" data-endpoint="{{ request()->url() }}">
    {{-- PROMO BANNER --}}
    <div class="dshop2-hero">
        <div>
            <span class="dshop2-hero-badge">Best Deals • Fresh Organic</span>
            <h1>Sale of the Month — Up to 56% Off</h1>
            <p>Browse our complete live catalog with instant category, price, and deal filters.</p>
        </div>
        <button type="button" class="dshop2-hero-cta" id="dshop2SaleBtn">Show Sale Items &rarr;</button>
    </div>

    {{-- HORIZONTAL TOP FILTER BAR --}}
    <div class="dshop2-bar">
        <div class="dshop2-bar-left">
            <select id="s2_category" class="dshop2-select" aria-label="Filter by category">
                <option value="">All Categories ({{ $categories->sum('count') }})</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat['id'] }}" @selected((string) ($filters['category'] ?? '') === (string) $cat['id'])>
                        {{ $cat['name'] }} ({{ $cat['count'] }})
                    </option>
                @endforeach
            </select>

            <select id="s2_price" class="dshop2-select" aria-label="Filter by price">
                <option value="">All Prices</option>
                <option value="0-10" @selected(($filters['min_price'] ?? '') === '0' && ($filters['max_price'] ?? '') === '10')>Under $10</option>
                <option value="10-20" @selected(($filters['min_price'] ?? '') === '10' && ($filters['max_price'] ?? '') === '20')>$10 – $20</option>
                <option value="20-50" @selected(($filters['min_price'] ?? '') === '20' && ($filters['max_price'] ?? '') === '50')>$20 – $50</option>
                <option value="50-" @selected(($filters['min_price'] ?? '') === '50' && ($filters['max_price'] ?? '') === '')>$50 &amp; Above</option>
            </select>

            <select id="s2_deal" class="dshop2-select" aria-label="Filter by deal or availability">
                <option value="">All Availability</option>
                <option value="in_stock" @selected(($filters['in_stock'] ?? false) && !($filters['on_sale'] ?? false))>In Stock Only</option>
                <option value="on_sale" @selected($filters['on_sale'] ?? false)>On Sale / Offer Price</option>
            </select>

            <input type="text" id="s2_q" class="dshop2-input" value="{{ $filters['q'] ?? '' }}" placeholder="Filter products...">
        </div>

        <div class="dshop2-bar-right">
            <select id="s2_sort" class="dshop2-select" aria-label="Sort products">
                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Sort: Latest</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: Low to High</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: High to Low</option>
                <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>Name: A to Z</option>
                <option value="name_desc" @selected(($filters['sort'] ?? '') === 'name_desc')>Name: Z to A</option>
            </select>

            <select id="s2_per_page" class="dshop2-select" aria-label="Products per page">
                @foreach([8, 12, 16, 24] as $pp)
                    <option value="{{ $pp }}" @selected(($filters['per_page'] ?? 12) == $pp)>Show: {{ $pp }}</option>
                @endforeach
            </select>

            <div style="display:flex;gap:4px;">
                <button type="button" class="dshop2-view-btn active" data-view="grid">Grid</button>
                <button type="button" class="dshop2-view-btn" data-view="list">List</button>
            </div>
        </div>
    </div>

    {{-- ACTIVE FILTER CHIPS & COUNT BAR --}}
    <div class="dshop2-active-strip">
        <div class="dshop2-chips" id="s2ActiveChips">
            <span style="color:#6b7280;">Active Filters: <strong>None</strong></span>
        </div>
        <div style="color:#4b5563;">
            <strong id="s2CountText" style="color:#1a1a1a;">{{ $totalProducts }}</strong> Results Found
        </div>
    </div>

    {{-- PRODUCT GRID & PAGINATION --}}
    <div id="s2Grid" class="dshop2-grid"></div>
    <div id="s2Pag" class="dshop2-pag"></div>
</section>

{{-- QUICK VIEW MODAL --}}
<div id="dshop2Modal" role="dialog" aria-modal="true">
    <div class="dshop2-modal-card">
        <button type="button" class="dshop2-modal-close" id="s2ModalClose">&times;</button>
        <div style="display:flex;align-items:center;justify-content:center;background:#f9fafb;border-radius:10px;padding:16px;">
            <img id="s2QmImg" src="" alt="" style="max-width:100%;max-height:240px;object-fit:contain;">
        </div>
        <div style="display:flex;flex-direction:column;">
            <span id="s2QmCat" class="dshop2-cat"></span>
            <h3 id="s2QmTitle" style="font-size:20px;font-weight:700;margin:0 0 8px;"></h3>
            <div style="margin-bottom:12px;">
                <span id="s2QmPrice" class="dshop2-price" style="font-size:20px;color:#00b207;"></span>
                <span id="s2QmOld" class="dshop2-old"></span>
            </div>
            <p id="s2QmDesc" style="font-size:13.5px;color:#555;line-height:1.55;margin-bottom:18px;"></p>
            <div style="margin-top:auto;display:flex;gap:10px;">
                <button type="button" id="s2QmAdd" class="dshop2-hero-cta" style="flex:1;">Add to Cart</button>
                <a id="s2QmLink" href="#" style="padding:11px 16px;border-radius:999px;border:1.5px solid #00b207;color:#00b207;text-decoration:none;font-weight:600;font-size:13.5px;white-space:nowrap;">Full Details</a>
            </div>
        </div>
    </div>
</div>

<div id="dshop2Toast"></div>

<script>
(function () {
    const app = document.getElementById('dynamicShop2App');
    if (!app) return;

    const endpoint = app.dataset.endpoint;
    const grid = document.getElementById('s2Grid');
    const pagBox = document.getElementById('s2Pag');
    const countText = document.getElementById('s2CountText');
    const chipsBox = document.getElementById('s2ActiveChips');
    const modal = document.getElementById('dshop2Modal');
    const toast = document.getElementById('dshop2Toast');

    const elCat = document.getElementById('s2_category');
    const elPrice = document.getElementById('s2_price');
    const elDeal = document.getElementById('s2_deal');
    const elQ = document.getElementById('s2_q');
    const elSort = document.getElementById('s2_sort');
    const elPer = document.getElementById('s2_per_page');

    let currentPage = {{ $paginator->currentPage() }};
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

    function getStore(k) { try { return JSON.parse(localStorage.getItem(k) || '[]'); } catch { return []; } }
    function setStore(k, v) { localStorage.setItem(k, JSON.stringify(v)); window.dispatchEvent(new Event('storage')); }

    function addCart(p) {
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

    function toggleWish(p, btn) {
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

    function openQV(p) {
        document.getElementById('s2QmImg').src = p.image;
        document.getElementById('s2QmCat').textContent = p.category_name;
        document.getElementById('s2QmTitle').textContent = p.title;
        document.getElementById('s2QmPrice').textContent = p.price_formatted;
        document.getElementById('s2QmOld').textContent = p.regular_formatted || '';
        document.getElementById('s2QmDesc').textContent = p.details || 'Fresh, quality-checked organic product.';
        document.getElementById('s2QmLink').href = p.url;
        const addBtn = document.getElementById('s2QmAdd');
        addBtn.disabled = !p.in_stock;
        addBtn.textContent = p.in_stock ? 'Add to Cart' : 'Out of Stock';
        addBtn.onclick = () => { addCart(p); modal.classList.remove('open'); };
        modal.classList.add('open');
    }

    function renderChips() {
        const chips = [];
        if (elCat.value) chips.push({ key: 'cat', label: elCat.options[elCat.selectedIndex].text.replace(/\s*\(\d+\)$/, '') });
        if (elPrice.value) chips.push({ key: 'price', label: elPrice.options[elPrice.selectedIndex].text });
        if (elDeal.value) chips.push({ key: 'deal', label: elDeal.options[elDeal.selectedIndex].text });
        if (elQ.value.trim()) chips.push({ key: 'q', label: 'Search: "' + elQ.value.trim() + '"' });

        if (!chips.length) {
            chipsBox.innerHTML = '<span style="color:#6b7280;">Active Filters: <strong>None</strong></span>';
            return;
        }
        chipsBox.innerHTML = '<span style="color:#6b7280;">Active Filters:</span>' +
            chips.map(c => `<span class="dshop2-chip">${esc(c.label)} <button type="button" data-rm="${c.key}">&times;</button></span>`).join('') +
            `<button type="button" class="dshop2-clear-link" id="s2ClearAll">Clear All</button>`;

        chipsBox.querySelectorAll('[data-rm]').forEach(btn => {
            btn.addEventListener('click', () => {
                if (btn.dataset.rm === 'cat') elCat.value = '';
                if (btn.dataset.rm === 'price') elPrice.value = '';
                if (btn.dataset.rm === 'deal') elDeal.value = '';
                if (btn.dataset.rm === 'q') elQ.value = '';
                fetchShop(true);
            });
        });
        const clr = document.getElementById('s2ClearAll');
        if (clr) clr.addEventListener('click', resetAll);
    }

    function resetAll() {
        elCat.value = '';
        elPrice.value = '';
        elDeal.value = '';
        elQ.value = '';
        elSort.value = 'latest';
        elPer.value = '12';
        fetchShop(true);
    }

    function renderGrid(products) {
        const wishlist = getStore('wishlist');
        if (!products.length) {
            grid.innerHTML = `<div class="dshop2-empty" style="grid-column:1/-1;">
                <h3 style="margin:0 0 8px;font-size:18px;">No products matched your filters</h3>
                <p style="color:#6b7280;margin:0 0 16px;font-size:14px;">Reset the filters to view all available store products.</p>
                <button type="button" id="s2EmptyReset" class="dshop2-hero-cta">Reset Filters</button>
            </div>`;
            const er = document.getElementById('s2EmptyReset');
            if (er) er.addEventListener('click', resetAll);
            return;
        }

        grid.innerHTML = products.map((p, i) => {
            const wished = wishlist.some(w => String(w.id) === String(p.id) || w.name === p.title);
            const badge = !p.in_stock
                ? `<span class="dshop2-badge dshop2-badge-out">Out of Stock</span>`
                : (p.discount_percent > 0 ? `<span class="dshop2-badge dshop2-badge-sale">Sale ${p.discount_percent}%</span>` : '');

            return `<article class="dshop2-card" data-idx="${i}">
                ${badge}
                <div class="dshop2-actions-float">
                    <button type="button" class="dshop2-icon-btn js-w ${wished ? 'wish-active' : ''}" title="Wishlist">&#9825;</button>
                    <button type="button" class="dshop2-icon-btn js-q" title="Quick View">&#128065;</button>
                </div>
                <a class="dshop2-thumb-link" href="${esc(p.url)}">
                    <img src="${esc(p.image)}" alt="${esc(p.title)}" loading="lazy">
                </a>
                <div class="dshop2-body">
                    <div class="dshop2-cat">${esc(p.category_name)}</div>
                    <a class="dshop2-title" href="${esc(p.url)}">${esc(p.title)}</a>
                    <div class="dshop2-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="dshop2-desc">${esc(p.details)}</p>
                    <div class="dshop2-foot">
                        <div>
                            <span class="dshop2-price">${esc(p.price_formatted)}</span>
                            ${p.regular_formatted ? `<span class="dshop2-old">${esc(p.regular_formatted)}</span>` : ''}
                        </div>
                        <button type="button" class="dshop2-bag js-c" title="Add to Cart" ${p.in_stock ? '' : 'disabled'}>&#128722;</button>
                    </div>
                </div>
            </article>`;
        }).join('');

        grid.querySelectorAll('.dshop2-card').forEach(card => {
            const p = products[Number(card.dataset.idx)];
            card.querySelector('.js-c').addEventListener('click', () => addCart(p));
            card.querySelector('.js-w').addEventListener('click', (e) => toggleWish(p, e.currentTarget));
            card.querySelector('.js-q').addEventListener('click', () => openQV(p));
        });
    }

    function renderPag(meta) {
        if (meta.last_page <= 1) { pagBox.innerHTML = ''; return; }
        let html = '';
        if (meta.current_page > 1) html += `<button type="button" class="dshop2-pg-btn" data-pg="${meta.current_page - 1}">&lsaquo;</button>`;
        for (let pg = 1; pg <= meta.last_page; pg++) {
            html += `<button type="button" class="dshop2-pg-btn ${pg === meta.current_page ? 'active' : ''}" data-pg="${pg}">${pg}</button>`;
        }
        if (meta.current_page < meta.last_page) html += `<button type="button" class="dshop2-pg-btn" data-pg="${meta.current_page + 1}">&rsaquo;</button>`;
        pagBox.innerHTML = html;
        pagBox.querySelectorAll('[data-pg]').forEach(btn => {
            btn.addEventListener('click', () => {
                currentPage = Number(btn.dataset.pg);
                fetchShop(false);
                window.scrollTo({ top: app.offsetTop - 20, behavior: 'smooth' });
            });
        });
    }

    function fetchShop(resetPage = true) {
        if (resetPage) currentPage = 1;
        const params = new URLSearchParams();
        if (elCat.value) params.set('category', elCat.value);
        if (elQ.value.trim()) params.set('q', elQ.value.trim());
        if (elPrice.value) {
            const [mn, mx] = elPrice.value.split('-');
            if (mn !== '') params.set('min_price', mn);
            if (mx !== '') params.set('max_price', mx);
        }
        if (elDeal.value === 'in_stock') params.set('in_stock', '1');
        if (elDeal.value === 'on_sale') params.set('on_sale', '1');
        if (elSort.value && elSort.value !== 'latest') params.set('sort', elSort.value);
        if (elPer.value && elPer.value !== '12') params.set('per_page', elPer.value);
        if (currentPage > 1) params.set('page', String(currentPage));

        const qs = params.toString();
        const url = endpoint + (qs ? '?' + qs : '');
        window.history.replaceState({}, '', url);

        renderChips();
        grid.classList.add('dshop2-loading');
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                currentProducts = data.products || [];
                currentMeta = data;
                countText.textContent = data.total ?? currentProducts.length;
                renderGrid(currentProducts);
                renderPag(currentMeta);
            })
            .catch(() => showToast('Could not load products. Please refresh.'))
            .finally(() => grid.classList.remove('dshop2-loading'));
    }

    [elCat, elPrice, elDeal, elSort, elPer].forEach(el => el.addEventListener('change', () => fetchShop(true)));

    let t;
    elQ.addEventListener('input', () => { clearTimeout(t); t = setTimeout(() => fetchShop(true), 260); });

    document.getElementById('dshop2SaleBtn').addEventListener('click', () => {
        elDeal.value = 'on_sale';
        fetchShop(true);
    });

    document.querySelectorAll('.dshop2-view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.dshop2-view-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            grid.classList.toggle('list-mode', btn.dataset.view === 'list');
        });
    });

    document.getElementById('s2ModalClose').addEventListener('click', () => modal.classList.remove('open'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });

    renderChips();
    renderGrid(currentProducts);
    renderPag(currentMeta);
})();
</script>

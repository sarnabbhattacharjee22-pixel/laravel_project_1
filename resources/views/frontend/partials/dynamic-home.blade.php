<style>
    .dhome-font { font-family: 'Poppins', system-ui, -apple-system, sans-serif; color: #1a1a1a; }
    .dhome-container { max-width: 1320px; margin: 0 auto; padding: 0 20px; }

    /* Hero */
    .dhome-hero {
        background: linear-gradient(120deg, #f2f5f2 0%, #edf7ed 60%, #e5f5e5 100%);
        padding: 48px 0 56px;
        position: relative;
        overflow: hidden;
    }
    .dhome-hero-grid { display: grid; grid-template-columns: 1.05fr 1fr; gap: 36px; align-items: center; }
    @media (max-width: 900px) { .dhome-hero-grid { grid-template-columns: 1fr; text-align: center; } }
    .dhome-hero-badge { display: inline-block; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: #00b207; margin-bottom: 10px; }
    .dhome-hero h1 { font-size: clamp(32px, 4.5vw, 54px); font-weight: 700; line-height: 1.15; margin: 0 0 16px; color: #1a1a1a; }
    .dhome-hero p { font-size: 15.5px; color: #555; line-height: 1.65; margin: 0 0 26px; max-width: 540px; }
    @media (max-width: 900px) { .dhome-hero p { margin-left: auto; margin-right: auto; } }
    .dhome-btn { display: inline-flex; align-items: center; gap: 8px; background: #00b207; color: #fff; border: none; border-radius: 999px; padding: 13px 30px; font-weight: 600; font-size: 15px; text-decoration: none; cursor: pointer; transition: background .15s, transform .15s; }
    .dhome-btn:hover { background: #009406; color: #fff; transform: translateY(-1px); }
    .dhome-btn-outline { display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #00b207; border: 1.5px solid #00b207; border-radius: 999px; padding: 11px 24px; font-weight: 600; font-size: 14.5px; text-decoration: none; }
    .dhome-btn-outline:hover { background: #00b207; color: #fff; }
    .dhome-hero-img { width: 100%; max-height: 430px; object-fit: contain; display: block; margin: 0 auto; }

    /* Service Features Strip */
    .dhome-features { margin-top: -28px; position: relative; z-index: 3; }
    .dhome-features-box { background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; box-shadow: 0 12px 32px rgba(0,0,0,.06); display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; padding: 24px 26px; }
    @media (max-width: 900px) { .dhome-features-box { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 520px) { .dhome-features-box { grid-template-columns: 1fr; } }
    .dhome-feat-item { display: flex; align-items: center; gap: 14px; }
    .dhome-feat-item img { width: 40px; height: 40px; object-fit: contain; flex-shrink: 0; }
    .dhome-feat-item h4 { font-size: 15px; font-weight: 600; margin: 0 0 2px; }
    .dhome-feat-item p { font-size: 12.5px; color: #777; margin: 0; }

    /* Section Headings */
    .dhome-sec { padding: 56px 0 16px; }
    .dhome-sec-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 12px; margin-bottom: 26px; }
    .dhome-sec-head h2 { font-size: clamp(24px, 3vw, 32px); font-weight: 700; margin: 0; }
    .dhome-sec-head a { color: #00b207; font-weight: 600; text-decoration: none; font-size: 14.5px; }

    /* Dynamic Categories Grid */
    .dhome-cat-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 18px; }
    @media (max-width: 1100px) { .dhome-cat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 560px)  { .dhome-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .dhome-cat-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; padding: 22px 14px; text-align: center; text-decoration: none; color: #1a1a1a; transition: all .2s; display: flex; flex-direction: column; align-items: center; }
    .dhome-cat-card:hover { border-color: #00b207; box-shadow: 0 10px 24px rgba(0,178,7,.12); transform: translateY(-2px); color: #00b207; }
    .dhome-cat-card img { width: 58px; height: 58px; object-fit: contain; margin-bottom: 12px; }
    .dhome-cat-name { font-size: 15px; font-weight: 600; margin-bottom: 4px; }
    .dhome-cat-cnt { font-size: 12.5px; color: #808080; }

    /* Interactive Product Category Tabs */
    .dhome-tabs { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 26px; }
    .dhome-tab { border: 1px solid #e5e7eb; background: #fff; color: #4b5563; padding: 8px 18px; border-radius: 999px; font-size: 13.5px; font-weight: 500; cursor: pointer; transition: all .15s; }
    .dhome-tab:hover { border-color: #00b207; color: #00b207; }
    .dhome-tab.active { background: #00b207; border-color: #00b207; color: #fff; }

    /* Product Cards Grid */
    .dhome-prod-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }
    @media (max-width: 1150px) { .dhome-prod-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 820px)  { .dhome-prod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 520px)  { .dhome-prod-grid { grid-template-columns: 1fr; } }

    .dhome-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; position: relative; transition: border-color .2s, box-shadow .2s; }
    .dhome-card:hover { border-color: #00b207; box-shadow: 0 8px 24px rgba(0, 178, 7, 0.14); }
    .dhome-badge { position: absolute; top: 12px; left: 12px; z-index: 2; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 500; color: #fff; }
    .dhome-badge-sale { background: #ea4b48; }
    .dhome-badge-out { background: #1a1a1a; }
    .dhome-float { position: absolute; top: 12px; right: 12px; z-index: 2; display: flex; flex-direction: column; gap: 6px; }
    .dhome-ico-btn { width: 34px; height: 34px; border-radius: 50%; border: 1px solid #f2f2f2; background: #fff; color: #1a1a1a; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 14px; transition: all .15s; box-shadow: 0 2px 6px rgba(0,0,0,.05); }
    .dhome-ico-btn:hover, .dhome-ico-btn.wish-active { background: #00b207; color: #fff; border-color: #00b207; }
    .dhome-thumb { display: flex; align-items: center; justify-content: center; padding: 18px; height: 215px; background: #fff; }
    .dhome-thumb img { max-width: 100%; max-height: 100%; object-fit: contain; transition: transform .25s ease; }
    .dhome-card:hover .dhome-thumb img { transform: scale(1.04); }
    .dhome-cbody { padding: 14px 16px 16px; display: flex; flex-direction: column; flex: 1; }
    .dhome-ccat { font-size: 12px; color: #00b207; font-weight: 500; margin-bottom: 3px; }
    .dhome-ctitle { font-size: 15px; font-weight: 500; color: #4d4d4d; text-decoration: none; margin-bottom: 4px; line-height: 1.4; }
    .dhome-card:hover .dhome-ctitle { color: #00b207; }
    .dhome-stars { color: #ff8a00; font-size: 13px; letter-spacing: 1px; margin-bottom: 6px; }
    .dhome-cfoot { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .dhome-price { font-size: 16px; font-weight: 600; color: #1a1a1a; }
    .dhome-old { font-size: 13.5px; color: #999; text-decoration: line-through; margin-left: 5px; }
    .dhome-bag { width: 40px; height: 40px; border-radius: 50%; border: none; background: #f2f2f2; color: #1a1a1a; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 17px; transition: all .15s; flex-shrink: 0; }
    .dhome-card:hover .dhome-bag:not(:disabled), .dhome-bag:hover:not(:disabled) { background: #00b207; color: #fff; }
    .dhome-bag:disabled { opacity: 0.45; cursor: not-allowed; }

    /* Promo Banners */
    .dhome-promos { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; margin-top: 52px; }
    @media (max-width: 900px) { .dhome-promos { grid-template-columns: 1fr; } }
    .dhome-promo { border-radius: 12px; padding: 34px 26px; color: #fff; min-height: 250px; display: flex; flex-direction: column; justify-content: center; background-size: cover; background-position: center; }
    .dhome-promo span { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; opacity: .9; margin-bottom: 6px; }
    .dhome-promo h3 { font-size: 26px; font-weight: 700; margin: 0 0 10px; line-height: 1.2; color: #fff; }
    .dhome-promo p { font-size: 14px; margin: 0 0 18px; opacity: .9; }

    /* 3-Column Highlights (Hot Deals / Best Sellers / Top Picks) */
    .dhome-cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 52px; }
    @media (max-width: 991px) { .dhome-cols { grid-template-columns: 1fr; } }
    .dhome-col-title { font-size: 19px; font-weight: 600; margin: 0 0 16px; }
    .dhome-mini-list { display: flex; flex-direction: column; gap: 12px; }
    .dhome-mini-card { display: flex; align-items: center; gap: 14px; padding: 12px; border: 1px solid #e6e6e6; border-radius: 8px; background: #fff; text-decoration: none; color: inherit; transition: border-color .2s, box-shadow .2s; }
    .dhome-mini-card:hover { border-color: #00b207; box-shadow: 0 6px 18px rgba(0,178,7,.10); }
    .dhome-mini-card img { width: 72px; height: 72px; object-fit: contain; flex-shrink: 0; }

    /* Stats Strip */
    .dhome-stats { margin-top: 64px; background: linear-gradient(rgba(0,38,3,.86), rgba(0,38,3,.86)), url('{{ asset("frontend/assets/bg-stats.jpg") }}') center/cover no-repeat; padding: 54px 20px; color: #fff; }
    .dhome-stats-grid { max-width: 1320px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; text-align: center; }
    .dhome-stat { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15); border-radius: 10px; padding: 26px 16px; }
    .dhome-stat-v { font-size: 36px; font-weight: 700; color: #00b207; line-height: 1.1; }

    /* Quick View Modal & Toast */
    #dhomeModal { position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 99999; display: none; align-items: center; justify-content: center; padding: 16px; }
    #dhomeModal.open { display: flex; }
    .dhome-modal-card { background: #fff; border-radius: 14px; max-width: 720px; width: 100%; padding: 26px; display: grid; grid-template-columns: 260px 1fr; gap: 24px; position: relative; }
    @media (max-width: 680px) { .dhome-modal-card { grid-template-columns: 1fr; } }
    .dhome-modal-close { position: absolute; top: 12px; right: 14px; border: none; background: #f3f4f6; width: 32px; height: 32px; border-radius: 50%; font-size: 18px; cursor: pointer; }
    #dhomeToast { position: fixed; bottom: 24px; right: 24px; z-index: 999999; background: #111827; color: #fff; padding: 12px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 500; box-shadow: 0 10px 25px rgba(0,0,0,.22); display: none; }
</style>

<div class="dhome-font" id="dynamicHomeApp">
    {{-- 1. HERO SECTION --}}
    <section class="dhome-hero">
        <div class="dhome-container">
            <div class="dhome-hero-grid">
                <div>
                    <span class="dhome-hero-badge">{{ $pageSettings->about_badge ?? 'Welcome to Ecobazar' }}</span>
                    <h1>Fresh &amp; Healthy Organic Food</h1>
                    <p>{{ $pageSettings->about_intro ?? 'Free shipping on all your orders. We deliver farm-fresh organic fruits, vegetables, and everyday groceries straight to your door.' }}</p>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:flex-start;">
                        <a href="{{ route('frontend.shop') }}" class="dhome-btn">Shop Now &rarr;</a>
                        <a href="{{ route('frontend.shop2') }}" class="dhome-btn-outline">Explore Deals</a>
                    </div>
                </div>
                <div>
                    <img src="{{ asset('frontend/assets/hero-basket.png') }}" alt="Fresh Organic Produce" class="dhome-hero-img">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SERVICE FEATURES STRIP --}}
    <div class="dhome-features">
        <div class="dhome-container">
            <div class="dhome-features-box">
                <div class="dhome-feat-item">
                    <img src="{{ asset('frontend/assets/icon-shipping.png') }}" alt="Free Shipping">
                    <div><h4>Free Shipping</h4><p>Free shipping on all your orders</p></div>
                </div>
                <div class="dhome-feat-item">
                    <img src="{{ asset('frontend/assets/icon-support.png') }}" alt="Customer Support">
                    <div><h4>Customer Support 24/7</h4><p>Instant access to Support</p></div>
                </div>
                <div class="dhome-feat-item">
                    <img src="{{ asset('frontend/assets/icon-payment.png') }}" alt="Secure Payment">
                    <div><h4>100% Secure Payment</h4><p>We ensure your money is safe</p></div>
                </div>
                <div class="dhome-feat-item">
                    <img src="{{ asset('frontend/assets/icon-guarantee.png') }}" alt="Money-Back Guarantee">
                    <div><h4>Money-Back Guarantee</h4><p>30 Days Money-Back Guarantee</p></div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. DYNAMIC TOP CATEGORIES --}}
    <section class="dhome-sec">
        <div class="dhome-container">
            <div class="dhome-sec-head">
                <h2>Shop by Top Categories</h2>
                <a href="{{ route('frontend.shop') }}">View All &rarr;</a>
            </div>
            <div class="dhome-cat-grid">
                @foreach($categories->take(6) as $cat)
                    <a href="{{ route('frontend.shop', ['category' => $cat['id']]) }}" class="dhome-cat-card">
                        <img src="{{ asset(ltrim($cat['icon'], '/')) }}" alt="{{ $cat['name'] }}">
                        <div class="dhome-cat-name">{{ $cat['name'] }}</div>
                        <div class="dhome-cat-cnt">{{ $cat['count'] }} {{ Str::plural('Product', $cat['count']) }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. DYNAMIC FEATURED PRODUCTS WITH INTERACTIVE CATEGORY TABS --}}
    <section class="dhome-sec">
        <div class="dhome-container">
            <div class="dhome-sec-head" style="justify-content:center;text-align:center;flex-direction:column;align-items:center;">
                <h2>Introducing Our Products</h2>
            </div>

            <div class="dhome-tabs" id="dhomeCatTabs">
                <button type="button" class="dhome-tab active" data-cat="all">All ({{ $products->count() }})</button>
                @foreach($categories->take(6) as $cat)
                    <button type="button" class="dhome-tab" data-cat="{{ $cat['id'] }}">{{ $cat['name'] }}</button>
                @endforeach
            </div>

            <div id="dhomeProdGrid" class="dhome-prod-grid"></div>

            <div style="text-align:center;margin-top:32px;">
                <a href="{{ route('frontend.shop') }}" class="dhome-btn-outline">Browse Full Catalog &rarr;</a>
            </div>
        </div>
    </section>

    {{-- 5. PROMO BANNERS --}}
    <div class="dhome-container">
        <div class="dhome-promos">
            <div class="dhome-promo" style="background-image: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('{{ asset('frontend/assets/bg-sale-month.png') }}');">
                <span>Best Deals</span>
                <h3>Sale of the Month</h3>
                <p>Up to 56% off fresh organic picks</p>
                <a href="{{ route('frontend.shop', ['on_sale' => 1]) }}" class="dhome-btn" style="align-self:flex-start;padding:9px 22px;font-size:13.5px;">Shop Now &rarr;</a>
            </div>
            <div class="dhome-promo" style="background-image: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('{{ asset('frontend/assets/bg-promo-dark.jpg') }}');">
                <span>85% Fat Free</span>
                <h3>Low-Fat Fresh Cuts</h3>
                <p>Hand-selected quality everyday essentials</p>
                <a href="{{ route('frontend.shop2') }}" class="dhome-btn" style="align-self:flex-start;padding:9px 22px;font-size:13.5px;">Shop Now &rarr;</a>
            </div>
            <div class="dhome-promo" style="background-image: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('{{ asset('frontend/assets/bg-promo-blue.jpg') }}');">
                <span>Summer Sale</span>
                <h3>100% Fresh Fruit</h3>
                <p>Harvested daily from certified farms</p>
                <a href="{{ route('frontend.shop') }}" class="dhome-btn" style="align-self:flex-start;padding:9px 22px;font-size:13.5px;">Shop Now &rarr;</a>
            </div>
        </div>

        {{-- 6. HOT DEALS / BEST SELLERS / TOP PICKS --}}
        <div class="dhome-cols">
            <div>
                <h3 class="dhome-col-title">Hot Deals</h3>
                <div class="dhome-mini-list">
                    @foreach($saleProducts->take(3) as $item)
                        <a href="{{ $item['url'] }}" class="dhome-mini-card">
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                            <div>
                                <div style="font-size:14.5px;font-weight:500;color:#1a1a1a;">{{ $item['title'] }}</div>
                                <div style="margin:4px 0;">
                                    <span class="dhome-price">{{ $item['price_formatted'] }}</span>
                                    @if($item['regular_formatted'])<span class="dhome-old">{{ $item['regular_formatted'] }}</span>@endif
                                </div>
                                <div class="dhome-stars" style="margin:0;">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="dhome-col-title">Best Sellers</h3>
                <div class="dhome-mini-list">
                    @foreach($products->take(3) as $item)
                        <a href="{{ $item['url'] }}" class="dhome-mini-card">
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                            <div>
                                <div style="font-size:14.5px;font-weight:500;color:#1a1a1a;">{{ $item['title'] }}</div>
                                <div style="margin:4px 0;">
                                    <span class="dhome-price">{{ $item['price_formatted'] }}</span>
                                    @if($item['regular_formatted'])<span class="dhome-old">{{ $item['regular_formatted'] }}</span>@endif
                                </div>
                                <div class="dhome-stars" style="margin:0;">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="dhome-col-title">Budget Picks</h3>
                <div class="dhome-mini-list">
                    @foreach($products->sortBy('effective_price')->take(3) as $item)
                        <a href="{{ $item['url'] }}" class="dhome-mini-card">
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                            <div>
                                <div style="font-size:14.5px;font-weight:500;color:#1a1a1a;">{{ $item['title'] }}</div>
                                <div style="margin:4px 0;">
                                    <span class="dhome-price">{{ $item['price_formatted'] }}</span>
                                    @if($item['regular_formatted'])<span class="dhome-old">{{ $item['regular_formatted'] }}</span>@endif
                                </div>
                                <div class="dhome-stars" style="margin:0;">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- 7. LIVE STORE STATS --}}
    <section class="dhome-stats">
        <div class="dhome-stats-grid">
            @foreach(($pageSettings->about_stats ?? [['value'=>'12+','label'=>'Years of Excellence'],['value'=>'25k+','label'=>'Happy Customers'],['value'=>'45+','label'=>'Partner Farms']]) as $st)
                <div class="dhome-stat">
                    <div class="dhome-stat-v">{{ $st['value'] }}</div>
                    <div style="font-size:14px;color:#e5e7eb;margin-top:6px;">{{ $st['label'] }}</div>
                </div>
            @endforeach
            <div class="dhome-stat">
                <div class="dhome-stat-v">{{ $products->count() }}</div>
                <div style="font-size:14px;color:#e5e7eb;margin-top:6px;">Live Store Products</div>
            </div>
        </div>
    </section>
</div>

{{-- QUICK VIEW MODAL --}}
<div id="dhomeModal" role="dialog" aria-modal="true">
    <div class="dhome-modal-card">
        <button type="button" class="dhome-modal-close" id="dhModalClose">&times;</button>
        <div style="display:flex;align-items:center;justify-content:center;background:#f9fafb;border-radius:10px;padding:16px;">
            <img id="dhQmImg" src="" alt="" style="max-width:100%;max-height:240px;object-fit:contain;">
        </div>
        <div style="display:flex;flex-direction:column;">
            <span id="dhQmCat" class="dhome-ccat"></span>
            <h3 id="dhQmTitle" style="font-size:20px;font-weight:700;margin:0 0 8px;"></h3>
            <div style="margin-bottom:12px;">
                <span id="dhQmPrice" class="dhome-price" style="font-size:20px;color:#00b207;"></span>
                <span id="dhQmOld" class="dhome-old"></span>
            </div>
            <p id="dhQmDesc" style="font-size:13.5px;color:#555;line-height:1.55;margin-bottom:18px;"></p>
            <div style="margin-top:auto;display:flex;gap:10px;">
                <button type="button" id="dhQmAdd" class="dhome-btn" style="flex:1;justify-content:center;">Add to Cart</button>
                <a id="dhQmLink" href="#" class="dhome-btn-outline" style="white-space:nowrap;">Full Details</a>
            </div>
        </div>
    </div>
</div>

<div id="dhomeToast"></div>

<script>
(function () {
    const allProducts = @json($products);
    const grid = document.getElementById('dhomeProdGrid');
    const modal = document.getElementById('dhomeModal');
    const toast = document.getElementById('dhomeToast');
    if (!grid) return;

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
        document.getElementById('dhQmImg').src = p.image;
        document.getElementById('dhQmCat').textContent = p.category_name;
        document.getElementById('dhQmTitle').textContent = p.title;
        document.getElementById('dhQmPrice').textContent = p.price_formatted;
        document.getElementById('dhQmOld').textContent = p.regular_formatted || '';
        document.getElementById('dhQmDesc').textContent = p.details || 'Fresh, quality-checked organic product.';
        document.getElementById('dhQmLink').href = p.url;
        const addBtn = document.getElementById('dhQmAdd');
        addBtn.disabled = !p.in_stock;
        addBtn.textContent = p.in_stock ? 'Add to Cart' : 'Out of Stock';
        addBtn.onclick = () => { addCart(p); modal.classList.remove('open'); };
        modal.classList.add('open');
    }

    function render(catId) {
        const filtered = catId === 'all'
            ? allProducts.slice(0, 8)
            : allProducts.filter(p => String(p.category_id) === String(catId)).slice(0, 8);
        const wishlist = getStore('wishlist');

        if (!filtered.length) {
            grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:40px;border:1.5px dashed #d1d5db;border-radius:10px;color:#6b7280;">No products in this category yet.</div>`;
            return;
        }

        grid.innerHTML = filtered.map((p, i) => {
            const wished = wishlist.some(w => String(w.id) === String(p.id) || w.name === p.title);
            const badge = !p.in_stock
                ? `<span class="dhome-badge dhome-badge-out">Out of Stock</span>`
                : (p.discount_percent > 0 ? `<span class="dhome-badge dhome-badge-sale">Sale ${p.discount_percent}%</span>` : '');

            return `<article class="dhome-card" data-idx="${i}">
                ${badge}
                <div class="dhome-float">
                    <button type="button" class="dhome-ico-btn js-w ${wished ? 'wish-active' : ''}" title="Wishlist">&#9825;</button>
                    <button type="button" class="dhome-ico-btn js-q" title="Quick View">&#128065;</button>
                </div>
                <a class="dhome-thumb" href="${esc(p.url)}">
                    <img src="${esc(p.image)}" alt="${esc(p.title)}" loading="lazy">
                </a>
                <div class="dhome-cbody">
                    <div class="dhome-ccat">${esc(p.category_name)}</div>
                    <a class="dhome-ctitle" href="${esc(p.url)}">${esc(p.title)}</a>
                    <div class="dhome-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <div class="dhome-cfoot">
                        <div>
                            <span class="dhome-price">${esc(p.price_formatted)}</span>
                            ${p.regular_formatted ? `<span class="dhome-old">${esc(p.regular_formatted)}</span>` : ''}
                        </div>
                        <button type="button" class="dhome-bag js-c" title="Add to Cart" ${p.in_stock ? '' : 'disabled'}>&#128722;</button>
                    </div>
                </div>
            </article>`;
        }).join('');

        grid.querySelectorAll('.dhome-card').forEach(card => {
            const p = filtered[Number(card.dataset.idx)];
            card.querySelector('.js-c').addEventListener('click', () => addCart(p));
            card.querySelector('.js-w').addEventListener('click', (e) => toggleWish(p, e.currentTarget));
            card.querySelector('.js-q').addEventListener('click', () => openQV(p));
        });
    }

    document.querySelectorAll('#dhomeCatTabs .dhome-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('#dhomeCatTabs .dhome-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            render(tab.dataset.cat);
        });
    });

    document.getElementById('dhModalClose').addEventListener('click', () => modal.classList.remove('open'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });

    render('all');
})();
</script>

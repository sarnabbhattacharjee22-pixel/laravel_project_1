@extends('frontend.layout')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/shop1_style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/shop1_responsive.css') }}">
@endpush

@section('content')


<!-- ============================================== -->
    <!-- TOP BAR -->
    <!-- ============================================== -->
    <div class="top-bar py-2 text-muted border-bottom">
        <div class="container d-flex justify-content-center justify-content-lg-between align-items-center font-sm">
            <span class="d-none d-lg-flex align-items-center gap-1">
                <img src="{{ asset('frontend/assets/icon-gps.png') }}" alt="Location" width="14"> Store Location: Lincoln- 344, Illinois, Chicago, USA
            </span>
            <div class="d-flex gap-3">
                <div class="dropdown"><span class="dropdown-toggle cursor-pointer" role="button" data-bs-toggle="dropdown">Eng </span><ul class="dropdown-menu shadow-sm border-0 mt-2 font-sm"><li><a class="dropdown-item" href="#">Eng</a></li></ul></div>
                <div class="dropdown"><span class="dropdown-toggle cursor-pointer" role="button" data-bs-toggle="dropdown">USD </span><ul class="dropdown-menu shadow-sm border-0 mt-2 font-sm"><li><a class="dropdown-item" href="#">USD</a></li></ul></div>
                <span>|</span><span class="cursor-pointer">@auth<a href="{{ route('dashboard') }}" style="color:inherit;text-decoration:none;">Dashboard</a>@else<a href="{{ route('login') }}" style="color:inherit;text-decoration:none;">Sign In</a> / <a href="{{ route('register') }}" style="color:inherit;text-decoration:none;">Sign Up</a>@endauth</span>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- DESKTOP HEADER (Hidden on Mobile) -->
    <!-- ============================================== -->
    <div class="d-none d-lg-block">
        <div id="dynamic-header-wrapper" class="bg-white position-relative z-3 shadow-sm">
            
            <nav id="header-layout-default" class="navbar navbar-expand-lg py-3 d-block">
                <div class="container d-flex justify-content-between align-items-center position-relative">
                    <div class="collapse navbar-collapse">
                        <ul class="navbar-nav fw-medium gap-3">
                            <li class="nav-item dropdown"><a class="nav-link text-muted" href="#" role="button" data-bs-toggle="dropdown">Home <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.home') }}">Home 1</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-success fw-bold" href="#" role="button" data-bs-toggle="dropdown">Shop <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item text-success fw-bold" href="{{ route('frontend.shop') }}">Vegetables</a></li><li><a class="dropdown-item" href="{{ route('frontend.shop2') }}">Fresh Fruit</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted" href="#" role="button" data-bs-toggle="dropdown">Pages <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.cart') }}">Shopping Cart</a></li><li><a class="dropdown-item" href="{{ route('frontend.checkout') }}">Checkout</a></li><li><a class="dropdown-item" href="{{ route('frontend.wishlist') }}">Wishlist</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted" href="#" role="button" data-bs-toggle="dropdown">Blog <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="#">Blog Grid</a></li></ul></li>
                            <li class="nav-item"><a class="nav-link text-muted" href="{{ route('frontend.about') }}">About Us</a></li>
                        </ul>
                    </div>
                    <a class="navbar-brand position-absolute top-50 start-50 translate-middle m-0" href="{{ route('frontend.home') }}"><img src="{{ asset('frontend/assets/logo.png') }}" alt="Ecobazar" height="40"></a>
                    <div class="d-flex align-items-center gap-4 z-1">
                        <span class="fw-medium text-dark d-flex align-items-center"><img src="{{ asset('frontend/assets/teli_phone.png') }}" height="20" class="me-2" alt="Phone">(219) 555-0114</span>
                        <table border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center" valign="middle" class="px-2 cursor-pointer" onclick="toggleHeaderLayout()"><img src="{{ asset('frontend/assets/searchicon.png') }}" width="22" alt="Search"></td>
                                <td align="center" valign="middle" class="px-2 cursor-pointer position-relative" onclick="window.location.href='{{ route('frontend.wishlist') }}'"><img src="{{ asset('frontend/assets/wishlist.png') }}" width="24" alt="Wishlist"><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success wishlist-badge">0</span></td>
                                <td align="center" valign="middle" class="px-2 cursor-pointer position-relative" onclick="openCart()"><img src="{{ asset('frontend/assets/Cart.png') }}" width="24" alt="Cart"><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success cart-badge">0</span></td>
                                <td align="center" valign="middle" class="ps-2 cursor-pointer"><a href="{{ auth()->check() ? route('dashboard') : route('login') }}" title="{{ auth()->check() ? 'Dashboard' : 'Login / Register' }}" style="display:inline-flex;align-items:center;"><img src="{{ asset('frontend/assets/profile.png') }}" width="24" alt="Profile"></a></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </nav>

<style>
    .dblog-banner {
        background: linear-gradient(90deg, rgba(0,0,0,.72), rgba(0,0,0,.35)),
                    url('{{ asset("frontend/assets/bg-breadcrumb.jpg") }}') center/cover no-repeat;
        padding: 44px 20px; color: #fff; font-family: 'Poppins', system-ui, sans-serif;
    }
    .dblog-banner-in { max-width: 1320px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 15px; }
    .dblog-banner-in a { color: #ccc; text-decoration: none; }
    .dblog-banner-in .cur { color: #00b207; font-weight: 500; }

    .dblog-wrap { max-width: 1320px; margin: 0 auto; padding: 40px 20px 76px; font-family: 'Poppins', system-ui, sans-serif; color: #1a1a1a; }
    .dblog-layout { display: grid; grid-template-columns: 310px 1fr; gap: 30px; align-items: start; }
    @media (max-width: 991px) { .dblog-layout { grid-template-columns: 1fr; } }

    .dblog-sidebar { display: flex; flex-direction: column; gap: 20px; }
    .dblog-box { background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; padding: 20px; }
    .dblog-box h4 { font-size: 16.5px; font-weight: 600; margin: 0 0 14px; }
    .dblog-input {
        width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 6px !important;
        padding: 9px 12px !important; font-size: 13.5px; background: #fff !important; outline: none !important; box-sizing: border-box;
    }
    .dblog-input:focus { border-color: #00b207 !important; box-shadow: 0 0 0 3px rgba(0,178,7,.14) !important; }

    .dblog-cat-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; }
    .dblog-cat-btn {
        width: 100%; display: flex; justify-content: space-between; align-items: center;
        border: none; background: transparent; padding: 7px 10px; border-radius: 6px;
        font-size: 14px; color: #333; cursor: pointer; text-align: left; transition: all .15s;
    }
    .dblog-cat-btn:hover, .dblog-cat-btn.active { background: #f0fdf4; color: #00b207; font-weight: 600; }
    .dblog-cat-cnt { font-size: 12px; color: #666; background: #f3f4f6; padding: 1px 8px; border-radius: 999px; }

    .dblog-tags { display: flex; flex-wrap: wrap; gap: 8px; }
    .dblog-tag { border: none; background: #f2f2f2; color: #1a1a1a; font-size: 13px; padding: 6px 13px; border-radius: 999px; cursor: pointer; transition: all .15s; }
    .dblog-tag:hover, .dblog-tag.active { background: #00b207; color: #fff; }

    .dblog-recent-item { display: flex; gap: 12px; align-items: center; text-decoration: none; color: inherit; padding: 8px 0; border-bottom: 1px solid #f2f2f2; }
    .dblog-recent-item:last-child { border-bottom: none; padding-bottom: 0; }
    .dblog-recent-item img { width: 68px; height: 54px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }

    .dblog-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; padding: 12px 18px; margin-bottom: 24px; }
    .dblog-select { border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 7px 12px; font-size: 13.5px; background: #fff; outline: none; cursor: pointer; }

    .dblog-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
    @media (max-width: 700px) { .dblog-grid { grid-template-columns: 1fr; } }

    .dblog-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; overflow: hidden; display: flex; flex-direction: column; transition: border-color .2s, box-shadow .2s, transform .2s; }
    .dblog-card:hover { border-color: #00b207; box-shadow: 0 12px 28px rgba(0,178,7,.12); transform: translateY(-2px); }
    .dblog-thumb { position: relative; display: block; height: 240px; overflow: hidden; background: #f3f4f6; }
    .dblog-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s ease; }
    .dblog-card:hover .dblog-thumb img { transform: scale(1.04); }
    .dblog-date-badge { position: absolute; bottom: 14px; left: 14px; background: rgba(255,255,255,.94); border-radius: 6px; padding: 6px 12px; text-align: center; line-height: 1.1; box-shadow: 0 4px 12px rgba(0,0,0,.12); }
    .dblog-date-badge strong { display: block; font-size: 18px; color: #1a1a1a; }
    .dblog-date-badge span { font-size: 11px; color: #666; font-weight: 600; letter-spacing: .04em; }

    .dblog-body { padding: 20px; display: flex; flex-direction: column; flex: 1; }
    .dblog-meta { display: flex; flex-wrap: wrap; gap: 14px; font-size: 12.5px; color: #666; margin-bottom: 10px; }
    .dblog-title { font-size: 18px; font-weight: 600; color: #1a1a1a; text-decoration: none; line-height: 1.4; margin-bottom: 10px; }
    .dblog-card:hover .dblog-title { color: #00b207; }
    .dblog-excerpt { font-size: 14px; color: #666; line-height: 1.6; margin: 0 0 16px; }
    .dblog-readmore { margin-top: auto; color: #00b207; font-weight: 600; font-size: 14.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }

    .dblog-pag { display: flex; justify-content: center; gap: 8px; margin-top: 34px; flex-wrap: wrap; }
    .dblog-pg-btn { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e6e6e6; background: #fff; color: #666; font-weight: 500; cursor: pointer; }
    .dblog-pg-btn.active { background: #00b207; border-color: #00b207; color: #fff; }
    .dblog-loading { opacity: .45; pointer-events: none; transition: opacity .15s; }
</style>

<div class="dblog-banner">
    <div class="dblog-banner-in">
        <div>
            <a href="{{ route('frontend.home') }}">Home</a>
            <span>&rsaquo;</span>
            <span class="cur">Blog</span>
        </div>
        <div style="font-size:13.5px;color:#d1d5db;">Fresh Tips, Recipes &amp; Organic News</div>
    </div>
</div>

<section class="dblog-wrap" id="dynamicBlogApp" data-endpoint="{{ route('frontend.blog') }}">
    <div class="dblog-layout">
        {{-- SIDEBAR --}}
        <aside class="dblog-sidebar">
            <div class="dblog-box">
                <h4>Search Articles</h4>
                <input type="text" id="b_q" class="dblog-input" value="{{ $filters['q'] ?? '' }}" placeholder="Search blog posts...">
            </div>

            <div class="dblog-box">
                <h4>Top Categories</h4>
                <ul class="dblog-cat-list">
                    <li>
                        <button type="button" class="dblog-cat-btn {{ ($filters['category'] ?? '') === '' ? 'active' : '' }}" data-cat="">
                            <span>All Categories</span>
                            <span class="dblog-cat-cnt">{{ $totalAll }}</span>
                        </button>
                    </li>
                    @foreach($categories as $catName => $cnt)
                        <li>
                            <button type="button" class="dblog-cat-btn {{ ($filters['category'] ?? '') === $catName ? 'active' : '' }}" data-cat="{{ $catName }}">
                                <span>{{ $catName }}</span>
                                <span class="dblog-cat-cnt">{{ $cnt }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="dblog-box">
                <h4>Popular Tags</h4>
                <div class="dblog-tags">
                    @foreach($allTags as $tg)
                        <button type="button" class="dblog-tag {{ ($filters['tag'] ?? '') === $tg ? 'active' : '' }}" data-tag="{{ $tg }}">{{ $tg }}</button>
                    @endforeach
                </div>
            </div>

            <div class="dblog-box">
                <h4>Recently Added</h4>
                @foreach($recentPosts as $rp)
                    <a href="{{ $rp['url'] }}" class="dblog-recent-item">
                        <img src="{{ $rp['image'] }}" alt="{{ $rp['title'] }}">
                        <div>
                            <div style="font-size:13.5px;font-weight:600;line-height:1.35;margin-bottom:3px;">{{ Str::limit($rp['title'], 44) }}</div>
                            <div style="font-size:12px;color:#808080;">{{ $rp['date_formatted'] }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>

        {{-- MAIN ARTICLES --}}
        <div>
            <div class="dblog-toolbar">
                <div style="font-size:14px;color:#4b5563;">
                    <strong id="bCountText" style="color:#1a1a1a;">{{ $paginator->total() }}</strong> Articles Found
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <select id="b_sort" class="dblog-select" aria-label="Sort blog posts">
                        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Sort: Latest</option>
                        <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>Sort: Most Viewed</option>
                        <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Sort: Oldest</option>
                    </select>
                    <button type="button" id="bResetBtn" style="border:1px solid #d1d5db;background:#f9fafb;color:#374151;padding:7px 14px;border-radius:6px;font-size:13px;cursor:pointer;">Reset</button>
                </div>
            </div>

            <div id="bGrid" class="dblog-grid"></div>
            <div id="bPag" class="dblog-pag"></div>
        </div>
    </div>
</section>

<script>
(function () {
    const app = document.getElementById('dynamicBlogApp');
    if (!app) return;

    const endpoint = app.dataset.endpoint;
    const grid = document.getElementById('bGrid');
    const pagBox = document.getElementById('bPag');
    const countText = document.getElementById('bCountText');
    const elQ = document.getElementById('b_q');
    const elSort = document.getElementById('b_sort');

    let state = {
        q: @json($filters['q'] ?? ''),
        category: @json($filters['category'] ?? ''),
        tag: @json($filters['tag'] ?? ''),
        sort: @json($filters['sort'] ?? 'latest'),
        page: {{ $paginator->currentPage() }},
    };

    let currentPosts = @json($posts);
    let currentMeta = {
        total: {{ $paginator->total() }},
        current_page: {{ $paginator->currentPage() }},
        last_page: {{ $paginator->lastPage() }},
    };

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function render(posts) {
        if (!posts.length) {
            grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:52px 20px;border:1.5px dashed #d1d5db;border-radius:12px;background:#fff;">
                <h3 style="margin:0 0 8px;font-size:18px;">No articles matched your search</h3>
                <p style="color:#6b7280;margin:0 0 16px;font-size:14px;">Try another keyword or clear your active filters.</p>
                <button type="button" onclick="document.getElementById('bResetBtn').click()" style="background:#00b207;color:#fff;border:none;border-radius:999px;padding:10px 24px;font-weight:600;cursor:pointer;">Show All Articles</button>
            </div>`;
            return;
        }

        grid.innerHTML = posts.map(p => `
            <article class="dblog-card">
                <a href="${esc(p.url)}" class="dblog-thumb">
                    <img src="${esc(p.image)}" alt="${esc(p.title)}" loading="lazy">
                    <div class="dblog-date-badge">
                        <strong>${esc(p.day)}</strong>
                        <span>${esc(p.month)}</span>
                    </div>
                </a>
                <div class="dblog-body">
                    <div class="dblog-meta">
                        <span>&#127991; ${esc(p.category)}</span>
                        <span>&#128100; By ${esc(p.author_name)}</span>
                        <span>&#128065; ${p.views_count}</span>
                    </div>
                    <a href="${esc(p.url)}" class="dblog-title">${esc(p.title)}</a>
                    <p class="dblog-excerpt">${esc(p.excerpt)}</p>
                    <a href="${esc(p.url)}" class="dblog-readmore">Read More &rarr;</a>
                </div>
            </article>
        `).join('');
    }

    function renderPag(meta) {
        if (meta.last_page <= 1) { pagBox.innerHTML = ''; return; }
        let html = '';
        if (meta.current_page > 1) html += `<button type="button" class="dblog-pg-btn" data-pg="${meta.current_page - 1}">&lsaquo;</button>`;
        for (let i = 1; i <= meta.last_page; i++) {
            html += `<button type="button" class="dblog-pg-btn ${i === meta.current_page ? 'active' : ''}" data-pg="${i}">${i}</button>`;
        }
        if (meta.current_page < meta.last_page) html += `<button type="button" class="dblog-pg-btn" data-pg="${meta.current_page + 1}">&rsaquo;</button>`;
        pagBox.innerHTML = html;
        pagBox.querySelectorAll('[data-pg]').forEach(btn => {
            btn.addEventListener('click', () => {
                state.page = Number(btn.dataset.pg);
                fetchPosts(false);
                window.scrollTo({ top: app.offsetTop - 20, behavior: 'smooth' });
            });
        });
    }

    function fetchPosts(resetPage = true) {
        if (resetPage) state.page = 1;
        const params = new URLSearchParams();
        if (state.q) params.set('q', state.q);
        if (state.category) params.set('category', state.category);
        if (state.tag) params.set('tag', state.tag);
        if (state.sort && state.sort !== 'latest') params.set('sort', state.sort);
        if (state.page > 1) params.set('page', String(state.page));

        const url = endpoint + (params.toString() ? '?' + params.toString() : '');
        window.history.replaceState({}, '', url);

        grid.classList.add('dblog-loading');
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                currentPosts = data.posts || [];
                currentMeta = data;
                countText.textContent = data.total ?? currentPosts.length;
                render(currentPosts);
                renderPag(currentMeta);
            })
            .finally(() => grid.classList.remove('dblog-loading'));
    }

    let t;
    elQ.addEventListener('input', () => {
        clearTimeout(t);
        t = setTimeout(() => { state.q = elQ.value.trim(); fetchPosts(true); }, 250);
    });
    elSort.addEventListener('change', () => { state.sort = elSort.value; fetchPosts(true); });

    document.querySelectorAll('.dblog-cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.dblog-cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.category = btn.dataset.cat;
            fetchPosts(true);
        });
    });

    document.querySelectorAll('.dblog-tag').forEach(btn => {
        btn.addEventListener('click', () => {
            const wasActive = btn.classList.contains('active');
            document.querySelectorAll('.dblog-tag').forEach(b => b.classList.remove('active'));
            if (wasActive) {
                state.tag = '';
            } else {
                btn.classList.add('active');
                state.tag = btn.dataset.tag;
            }
            fetchPosts(true);
        });
    });

    document.getElementById('bResetBtn').addEventListener('click', () => {
        state = { q: '', category: '', tag: '', sort: 'latest', page: 1 };
        elQ.value = '';
        elSort.value = 'latest';
        document.querySelectorAll('.dblog-cat-btn').forEach(b => b.classList.toggle('active', b.dataset.cat === ''));
        document.querySelectorAll('.dblog-tag').forEach(b => b.classList.remove('active'));
        fetchPosts(true);
    });

    render(currentPosts);
    renderPag(currentMeta);
})();
</script>

<footer class="footer-section pt-5 pb-3 bg-dark">
        <div class="container pt-4">
            <div class="row g-4 mb-3">
                <div class="col-lg-3 pe-lg-4">
                    <img src="{{ asset('frontend/assets/logo-white.png') }}" width="140" class="mb-4" alt="Ecobazar">
                    <p class="text-white-50 font-sm mb-4 lh-lg">Morbi cursus porttitor enim lobortis molestie.</p>
                    <table border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="left" valign="top" class="pe-2">
                                <table border="0" cellpadding="0" cellspacing="0">
                                    <tr><td align="center" valign="middle" class="pb-1"><a href="tel:2195550114" class="text-white text-decoration-none fw-medium">(219) 555-0114</a></td></tr>
                                    <tr><td height="2" bgcolor="#00B207"></td></tr>
                                </table>
                            </td>
                            <td align="left" valign="middle" class="text-white-50 px-2 font-sm pb-1">or</td>
                            <td align="left" valign="top" class="ps-2">
                                <table border="0" cellpadding="0" cellspacing="0">
                                    <tr><td align="center" valign="middle" class="pb-1"><a href="mailto:Proxy@gmail.com" class="text-white text-decoration-none fw-medium">Proxy@gmail.com</a></td></tr>
                                    <tr><td height="2" bgcolor="#00B207"></td></tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-4">My Account</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">My Account</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Order History</a></li>
                        <li class="mb-3"><a href="{{ route('frontend.cart') }}" class="text-white-50 text-decoration-none font-sm hover-success">Shopping Cart</a></li>
                        <li class="mb-0"><a href="{{ route('frontend.wishlist') }}" class="text-white-50 text-decoration-none font-sm hover-success">Wishlist</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-4">Helps</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="{{ route('frontend.contact') }}" class="text-white-50 text-decoration-none font-sm hover-success">Contact</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Faqs</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Terms & Condition</a></li>
                        <li class="mb-0"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-4">Proxy</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="{{ route('frontend.about') }}" class="text-white-50 text-decoration-none font-sm hover-success">About</a></li>
                        <li class="mb-3"><a href="{{ route('frontend.shop') }}" class="text-white-50 text-decoration-none font-sm hover-success">Shop</a></li>
                        <li class="mb-3"><a href="{{ route('frontend.product') }}" class="text-white-50 text-decoration-none font-sm hover-success">Product</a></li>
                        <li class="mb-0"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Track Order</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-medium mb-4">Categories</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Fruit & Vegetables</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Meat & Fish</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Bread & Bakery</a></li>
                        <li class="mb-0"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Beauty & Health</a></li>
                    </ul>
                </div>
            </div>
            
            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mt-4 mb-4"><tr><td height="1" bgcolor="#333333"></td></tr></table>
            
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="left" valign="middle">
                        <p class="text-white-50 font-sm mb-0">Ecobazar eCommerce &copy; 2021. All Rights Reserved</p>
                    </td>
                    <td align="right" valign="middle">
                        <table border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center" valign="middle" class="ps-2"><img src="{{ asset('frontend/assets/pay-apple.png') }}" width="45" alt="Apple Pay"></td>
                                <td align="center" valign="middle" class="ps-2"><img src="{{ asset('frontend/assets/pay-visa.png') }}" width="45" alt="Visa"></td>
                                <td align="center" valign="middle" class="ps-2"><img src="{{ asset('frontend/assets/pay-discover.png') }}" width="45" alt="Discover"></td>
                                <td align="center" valign="middle" class="ps-2"><img src="{{ asset('frontend/assets/pay-mastercard.png') }}" width="45" alt="Mastercard"></td>
                                <td align="center" valign="middle" class="ps-2"><img src="{{ asset('frontend/assets/pay-secure.png') }}" width="60" alt="Secure Payment"></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </footer>

    <!-- CART SIDEBAR POPUP -->
    <div id="cart-overlay" class="cart-overlay" onclick="closeCart()"></div>
    <div id="cart-sidebar" class="cart-sidebar d-flex flex-column bg-white shadow">
        <div class="p-4 border-bottom border-light-subtle d-flex justify-content-between align-items-center">
            <h5 class="fw-bold m-0 text-dark">Shopping Cart (<span id="popup-cart-count">0</span>)</h5>
            <button class="btn btn-light rounded-circle bg-transparent border-0 p-1 fs-5 shadow-none" onclick="closeCart()"><i class="bi bi-x"></i></button>
        </div>
        <div id="popup-cart-list" class="p-4 flex-grow-1 overflow-auto"></div>
        <div class="p-4 bg-white border-top">
            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-4">
                <tr>
                    <td align="left" valign="middle" class="font-sm text-dark">Total:</td>
                    <td align="right" valign="middle" class="fw-bold text-dark fs-5" id="popup-cart-total">$0.00</td>
                </tr>
            </table>
            <a href="{{ route('frontend.checkout') }}" class="btn btn-success rounded-pill fw-bold w-100 py-3 mb-3 d-block text-center text-decoration-none border-0 shadow-none">Checkout</a>
            <a href="{{ route('frontend.cart') }}" class="btn btn-light bg-success-light text-success rounded-pill fw-bold w-100 py-3 shadow-none d-block text-center text-decoration-none border-0">Go To Cart</a>
        </div>
    </div>

<!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery Library & MixItUp Plugin -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mixitup/3.3.1/mixitup.min.js"></script>

    <!-- App Scripts -->
    <script src="{{ asset('frontend/ecommerce_app.js') }}"></script> 
    


@endsection

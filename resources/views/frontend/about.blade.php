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
    .eco-pg-banner { background: linear-gradient(90deg, rgba(0,0,0,.72), rgba(0,0,0,.35)), url('{{ asset("frontend/assets/bg-breadcrumb.jpg") }}') center/cover no-repeat; padding: 44px 20px; color: #fff; font-family: 'Poppins', system-ui, sans-serif; }
    .eco-pg-banner-in { max-width: 1320px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; font-size: 15px; }
    .eco-pg-banner-in a { color: #ccc; text-decoration: none; }
    .eco-pg-banner-in .cur { color: #00b207; font-weight: 500; }

    .eco-ab-wrap { max-width: 1320px; margin: 0 auto; padding: 60px 20px; font-family: 'Poppins', system-ui, sans-serif; color: #1a1a1a; }
    .eco-ab-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; }
    @media (max-width: 900px) { .eco-ab-grid { grid-template-columns: 1fr; } }
    .eco-ab-badge { display: inline-block; background: #edf7ed; color: #00b207; font-size: 13px; font-weight: 600; padding: 5px 14px; border-radius: 999px; margin-bottom: 14px; }
    .eco-ab-h1 { font-size: clamp(28px, 4vw, 42px); font-weight: 700; line-height: 1.2; margin: 0 0 18px; }
    .eco-ab-p { font-size: 15.5px; color: #666; line-height: 1.75; margin: 0 0 24px; }
    .eco-ab-img { width: 100%; border-radius: 14px; object-fit: cover; max-height: 440px; box-shadow: 0 16px 36px rgba(0,0,0,.08); }

    .eco-ab-feat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 22px; }
    @media (max-width: 600px) { .eco-ab-feat-grid { grid-template-columns: 1fr; } }
    .eco-ab-feat { display: flex; gap: 12px; align-items: flex-start; padding: 14px; border: 1px solid #ececec; border-radius: 10px; background: #fff; }
    .eco-ab-feat-ico { width: 40px; height: 40px; border-radius: 50%; background: #edf7ed; color: #00b207; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }

    .eco-ab-stats { background: linear-gradient(rgba(0,38,3,.86), rgba(0,38,3,.86)), url('{{ asset("frontend/assets/bg-stats.jpg") }}') center/cover no-repeat; padding: 54px 20px; color: #fff; font-family: 'Poppins', system-ui, sans-serif; }
    .eco-ab-stats-in { max-width: 1320px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; text-align: center; }
    .eco-ab-stat-box { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15); border-radius: 12px; padding: 26px 16px; }
    .eco-ab-stat-val { font-size: 36px; font-weight: 700; color: #00b207; line-height: 1.1; }

    /* Dynamic Featured Products on About */
    .eco-ab-prod-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-top: 24px; }
    @media (max-width: 1100px) { .eco-ab-prod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 540px)  { .eco-ab-prod-grid { grid-template-columns: 1fr; } }
    .eco-ab-pcard { background: #fff; border: 1px solid #e6e6e6; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; position: relative; transition: border-color .2s, box-shadow .2s; }
    .eco-ab-pcard:hover { border-color: #00b207; box-shadow: 0 8px 24px rgba(0,178,7,.14); }
    .eco-ab-pthumb { display: flex; align-items: center; justify-content: center; padding: 16px; height: 200px; background: #fff; }
    .eco-ab-pthumb img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .eco-ab-pbody { padding: 14px 16px 16px; display: flex; flex-direction: column; flex: 1; }
    .eco-ab-pbag { width: 38px; height: 38px; border-radius: 50%; border: none; background: #f2f2f2; color: #1a1a1a; cursor: pointer; font-size: 16px; transition: all .15s; }
    .eco-ab-pcard:hover .eco-ab-pbag, .eco-ab-pbag:hover { background: #00b207; color: #fff; }

    /* Team + Filter */
    .eco-ab-team-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 22px; margin-top: 28px; }
    .eco-ab-team-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 12px; text-align: center; padding: 24px 18px; transition: border-color .2s, box-shadow .2s; }
    .eco-ab-team-card:hover { border-color: #00b207; box-shadow: 0 12px 28px rgba(0,178,7,.10); }
    .eco-ab-team-card img { width: 106px; height: 106px; border-radius: 50%; object-fit: cover; margin-bottom: 14px; border: 3px solid #edf7ed; }

    .eco-ab-cta { display: inline-flex; align-items: center; gap: 6px; background: #00b207; color: #fff; padding: 12px 28px; border-radius: 999px; font-weight: 600; text-decoration: none; font-size: 14.5px; border: none; cursor: pointer; }
    .eco-ab-cta:hover { background: #009406; color: #fff; }
    .eco-ab-cat-pill { display: inline-flex; align-items: center; gap: 6px; padding: 7px 15px; border-radius: 999px; border: 1px solid #e5e7eb; background: #fff; color: #374151; text-decoration: none; font-size: 13.5px; transition: all .15s; }
    .eco-ab-cat-pill:hover { border-color: #00b207; background: #f0fdf4; color: #00b207; }

    .eco-ab-cta-box { background: linear-gradient(120deg, #f2fbf2, #e6f7e6); border: 1px solid #cceccc; border-radius: 14px; padding: 36px 28px; display: grid; grid-template-columns: 1fr 1.1fr; gap: 28px; align-items: center; }
    @media (max-width: 820px) { .eco-ab-cta-box { grid-template-columns: 1fr; } }
    .eco-ab-input { width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 8px !important; padding: 10px 13px !important; font-size: 14px; background: #fff !important; outline: none !important; box-sizing: border-box; }
    .eco-ab-input:focus { border-color: #00b207 !important; box-shadow: 0 0 0 3px rgba(0,178,7,.14) !important; }
    #abToast { position: fixed; bottom: 24px; right: 24px; z-index: 999999; background: #111827; color: #fff; padding: 12px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 500; box-shadow: 0 10px 25px rgba(0,0,0,.22); display: none; }
</style>

<div class="eco-pg-banner">
    <div class="eco-pg-banner-in">
        <div>
            <a href="{{ route('frontend.home') }}">Home</a>
            <span>&rsaquo;</span>
            <span class="cur">About Us</span>
        </div>
        <div style="font-size:13.5px;color:#d1d5db;">
            {{ $liveCounts['products'] }} Live Products &bull; {{ $liveCounts['categories'] }} Categories
        </div>
    </div>
</div>

{{-- 1. DYNAMIC HERO --}}
<section class="eco-ab-wrap">
    <div class="eco-ab-grid">
        <div>
            <span class="eco-ab-badge">{{ $pageSettings->about_badge }}</span>
            <h1 class="eco-ab-h1">{{ $pageSettings->about_title }}</h1>
            <p class="eco-ab-p">{{ $pageSettings->about_intro }}</p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;align-items:center;">
                <a href="{{ route('frontend.shop') }}" class="eco-ab-cta">Shop Now &rarr;</a>
                <a href="{{ route('frontend.contact') }}" style="color:#00b207;font-weight:600;text-decoration:none;">Contact Our Team</a>
            </div>
        </div>
        <div>
            <img src="{{ asset(ltrim($pageSettings->about_hero_image ?: '/frontend/assets/store-img-1.png', '/')) }}"
                 alt="{{ $pageSettings->about_title }}" class="eco-ab-img">
        </div>
    </div>
</section>

{{-- 2. DYNAMIC STATS + LIVE DB METRICS --}}
<section class="eco-ab-stats">
    <div class="eco-ab-stats-in">
        @foreach($pageSettings->about_stats ?? [] as $st)
            <div class="eco-ab-stat-box">
                <div class="eco-ab-stat-val">{{ $st['value'] }}</div>
                <div style="font-size:14.5px;color:#e5e7eb;margin-top:6px;">{{ $st['label'] }}</div>
            </div>
        @endforeach
        <div class="eco-ab-stat-box">
            <div class="eco-ab-stat-val">{{ $liveCounts['products'] }}</div>
            <div style="font-size:14.5px;color:#e5e7eb;margin-top:6px;">Live Store Products</div>
        </div>
        <div class="eco-ab-stat-box">
            <div class="eco-ab-stat-val">{{ $liveCounts['categories'] }}</div>
            <div style="font-size:14.5px;color:#e5e7eb;margin-top:6px;">Active Categories</div>
        </div>
    </div>
</section>

{{-- 3. DYNAMIC MISSION & FEATURES --}}
<section class="eco-ab-wrap">
    <div class="eco-ab-grid">
        <div>
            <img src="{{ asset(ltrim($pageSettings->about_mission_image ?: '/frontend/assets/store-img-2.png', '/')) }}"
                 alt="{{ $pageSettings->about_mission_title }}" class="eco-ab-img">
        </div>
        <div>
            <h2 style="font-size:32px;font-weight:700;margin:0 0 14px;line-height:1.25;">{{ $pageSettings->about_mission_title }}</h2>
            <p class="eco-ab-p">{{ $pageSettings->about_mission_body }}</p>
            <div class="eco-ab-feat-grid">
                @foreach($pageSettings->about_features ?? [] as $feat)
                    <div class="eco-ab-feat">
                        <div class="eco-ab-feat-ico">&#10003;</div>
                        <div>
                            <div style="font-weight:600;font-size:15px;margin-bottom:3px;">{{ $feat['title'] }}</div>
                            <div style="font-size:13px;color:#666;">{{ $feat['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 4. LIVE STOREFRONT CATEGORIES & FEATURED PRODUCTS FROM DB --}}
@if($featuredProducts->isNotEmpty())
<section class="eco-ab-wrap" style="padding-top:12px;">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:16px;">
        <div>
            <h2 style="font-size:28px;font-weight:700;margin:0 0 4px;">Fresh From Our Live Store</h2>
            <p style="color:#666;font-size:14.5px;margin:0;">Browse live products directly from our catalog.</p>
        </div>
        <a href="{{ route('frontend.shop') }}" style="color:#00b207;font-weight:600;text-decoration:none;">View Full Shop &rarr;</a>
    </div>

    @if($categories->isNotEmpty())
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px;">
            @foreach($categories as $cat)
                <a href="{{ route('frontend.shop', ['category' => $cat['id']]) }}" class="eco-ab-cat-pill">
                    {{ $cat['name'] }} <span style="font-size:12px;color:#808080;">({{ $cat['count'] }})</span>
                </a>
            @endforeach
        </div>
    @endif

    <div class="eco-ab-prod-grid">
        @foreach($featuredProducts as $idx => $p)
            <article class="eco-ab-pcard">
                @if($p['discount_percent'] > 0)
                    <span style="position:absolute;top:12px;left:12px;background:#ea4b48;color:#fff;font-size:11.5px;font-weight:600;padding:3px 9px;border-radius:4px;">Sale {{ $p['discount_percent'] }}%</span>
                @endif
                <a href="{{ $p['url'] }}" class="eco-ab-pthumb">
                    <img src="{{ $p['image'] }}" alt="{{ $p['title'] }}" loading="lazy">
                </a>
                <div class="eco-ab-pbody">
                    <span style="font-size:12px;color:#00b207;font-weight:500;">{{ $p['category_name'] }}</span>
                    <a href="{{ $p['url'] }}" style="font-size:15px;font-weight:600;color:#1a1a1a;text-decoration:none;margin:3px 0 8px;">{{ $p['title'] }}</a>
                    <div style="margin-top:auto;display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <span style="font-weight:700;font-size:15.5px;">{{ $p['price_formatted'] }}</span>
                            @if($p['regular_formatted'])
                                <span style="font-size:13px;color:#999;text-decoration:line-through;margin-left:4px;">{{ $p['regular_formatted'] }}</span>
                            @endif
                        </div>
                        <button type="button" class="eco-ab-pbag js-about-cart" data-idx="{{ $idx }}" title="Add to Cart">&#128722;</button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- 5. DYNAMIC TEAM SECTION --}}
@if(!empty($pageSettings->about_team))
<section class="eco-ab-wrap" style="padding-top:16px;">
    <div style="text-align:center;max-width:600px;margin:0 auto;">
        <h2 style="font-size:32px;font-weight:700;margin:0 0 8px;">Our Awesome Team</h2>
        <p style="color:#666;font-size:15px;margin:0;">Meet the people behind your daily fresh organic deliveries.</p>
    </div>
    <div class="eco-ab-team-grid">
        @foreach($pageSettings->about_team as $member)
            <div class="eco-ab-team-card">
                <img src="{{ asset(ltrim($member['avatar'] ?? '/frontend/assets/avatar-1.png', '/')) }}" alt="{{ $member['name'] }}">
                <div style="font-weight:600;font-size:17px;">{{ $member['name'] }}</div>
                <div style="font-size:13.5px;color:#00b207;margin-top:3px;">{{ $member['role'] }}</div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- 6. DYNAMIC QUICK INQUIRY CTA (SAVES DIRECTLY TO ADMIN INBOX) --}}
<section class="eco-ab-wrap" style="padding-top:10px;">
    <div class="eco-ab-cta-box">
        <div>
            <span class="eco-ab-badge">Partner or Ask Anything</span>
            <h2 style="font-size:28px;font-weight:700;margin:0 0 10px;">Have a Question for Our Team?</h2>
            <p style="font-size:14.5px;color:#4b5563;margin:0 0 14px;line-height:1.65;">
                Reach us directly at <strong>{{ $pageSettings->contact_phone }}</strong> or <strong>{{ $pageSettings->contact_email }}</strong>, or send a quick message right here.
            </p>
            <div style="font-size:13.5px;color:#374151;">&#128205; {{ $pageSettings->contact_address }}</div>
        </div>
        <form action="{{ route('frontend.contact.submit') }}" method="POST" style="display:grid;gap:12px;">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <input type="text" name="name" class="eco-ab-input" placeholder="Your Name *" required>
                <input type="email" name="email" class="eco-ab-input" placeholder="Your Email *" required>
            </div>
            <input type="text" name="subject" class="eco-ab-input" placeholder="Subject *" required>
            <textarea name="message" rows="3" class="eco-ab-input" placeholder="How can we help? *" required></textarea>
            <button type="submit" class="eco-ab-cta" style="justify-self:start;">Send Quick Message &rarr;</button>
        </form>
    </div>
</section>

<div id="abToast"></div>

<script>
(function () {
    const prods = @json($featuredProducts);
    const toast = document.getElementById('abToast');
    function showToast(msg) {
        toast.textContent = msg;
        toast.style.display = 'block';
        clearTimeout(showToast._t);
        showToast._t = setTimeout(() => { toast.style.display = 'none'; }, 2400);
    }
    document.querySelectorAll('.js-about-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            const p = prods[Number(btn.dataset.idx)];
            if (!p) return;
            try {
                const cart = JSON.parse(localStorage.getItem('cart') || '[]');
                const idx = cart.findIndex(i => String(i.id) === String(p.id) || i.name === p.title);
                if (idx >= 0) {
                    cart[idx].qty = (cart[idx].qty || cart[idx].quantity || 1) + 1;
                    cart[idx].quantity = cart[idx].qty;
                } else {
                    cart.push({ id: p.id, name: p.title, price: p.effective_price, image: p.image, qty: 1, quantity: 1 });
                }
                localStorage.setItem('cart', JSON.stringify(cart));
                window.dispatchEvent(new Event('storage'));
                showToast('Added "' + p.title + '" to cart');
            } catch {}
        });
    });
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

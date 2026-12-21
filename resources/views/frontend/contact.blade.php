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
    .eco-pg-banner-in { max-width: 1320px; margin: 0 auto; display: flex; align-items: center; gap: 10px; font-size: 15px; }
    .eco-pg-banner-in a { color: #ccc; text-decoration: none; }
    .eco-pg-banner-in .cur { color: #00b207; font-weight: 500; }
    .eco-ct-wrap { max-width: 1320px; margin: 0 auto; padding: 56px 20px 72px; font-family: 'Poppins', system-ui, sans-serif; color: #1a1a1a; }
    .eco-ct-grid { display: grid; grid-template-columns: 340px 1fr; gap: 28px; align-items: start; }
    @media (max-width: 900px) { .eco-ct-grid { grid-template-columns: 1fr; } }
    .eco-ct-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 12px; padding: 28px; box-shadow: 0 8px 24px rgba(0,0,0,.04); }
    .eco-ct-info-item { text-align: center; padding: 22px 12px; border-bottom: 1px solid #eeeeee; }
    .eco-ct-info-item:last-child { border-bottom: none; }
    .eco-ct-info-item img { width: 38px; height: 38px; object-fit: contain; margin-bottom: 10px; }
    .eco-ct-input { width: 100%; border: 1.5px solid #d1d5db !important; border-radius: 8px !important; padding: 12px 14px !important; font-size: 14px; outline: none !important; box-sizing: border-box; background: #fff !important; }
    .eco-ct-input:focus { border-color: #00b207 !important; box-shadow: 0 0 0 3px rgba(0,178,7,.14) !important; }
    .eco-ct-btn { background: #00b207; color: #fff; border: none; border-radius: 999px; padding: 13px 34px; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .15s; }
    .eco-ct-btn:hover { background: #009406; }
    .eco-ct-alert-ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
    .eco-ct-alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
</style>

<div class="eco-pg-banner">
    <div class="eco-pg-banner-in">
        <a href="{{ route('frontend.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span class="cur">Contact Us</span>
    </div>
</div>

<section class="eco-ct-wrap">
    <div class="eco-ct-grid">
        {{-- LEFT CONTACT INFO CARDS --}}
        <div class="eco-ct-card" style="padding: 10px 24px;">
            <div class="eco-ct-info-item">
                <img src="{{ asset('frontend/assets/icon-location.png') }}" alt="Address">
                <div style="font-size:14.5px;color:#333;line-height:1.6;">{{ $pageSettings->contact_address }}</div>
            </div>
            <div class="eco-ct-info-item">
                <img src="{{ asset('frontend/assets/icon-mail.png') }}" alt="Email">
                <div style="font-size:14.5px;color:#333;">
                    <a href="mailto:{{ $pageSettings->contact_email }}" style="color:inherit;text-decoration:none;">{{ $pageSettings->contact_email }}</a>
                </div>
            </div>
            <div class="eco-ct-info-item">
                <img src="{{ asset('frontend/assets/icon-phone.png') }}" alt="Phone">
                <div style="font-size:14.5px;color:#333;">{{ $pageSettings->contact_phone }}</div>
                @if($pageSettings->contact_hours)
                    <div style="font-size:12.5px;color:#666;margin-top:4px;">{{ $pageSettings->contact_hours }}</div>
                @endif
            </div>
        </div>

        {{-- RIGHT DYNAMIC CONTACT FORM --}}
        <div class="eco-ct-card">
            <h1 style="font-size:26px;font-weight:700;margin:0 0 8px;">{{ $pageSettings->contact_title }}</h1>
            <p style="font-size:14.5px;color:#666;margin:0 0 24px;line-height:1.6;">{{ $pageSettings->contact_subtitle }}</p>

            @if(session('contact_success'))
                <div class="eco-ct-alert-ok">&#10003; {{ session('contact_success') }}</div>
            @endif
            @if($errors->any())
                <div class="eco-ct-alert-err">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('frontend.contact.submit') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div>
                        <input type="text" name="name" class="eco-ct-input" value="{{ old('name') }}" placeholder="Your Name *" required>
                    </div>
                    <div>
                        <input type="email" name="email" class="eco-ct-input" value="{{ old('email') }}" placeholder="Your Email *" required>
                    </div>
                </div>
                <div style="margin-bottom:16px;">
                    <input type="text" name="subject" class="eco-ct-input" value="{{ old('subject') }}" placeholder="Subject *" required>
                </div>
                <div style="margin-bottom:20px;">
                    <textarea name="message" rows="5" class="eco-ct-input" placeholder="Write your message here... *" required>{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="eco-ct-btn">Send Message</button>
            </form>
        </div>
    </div>

    @if($pageSettings->contact_map_embed)
        <div style="margin-top:40px;border-radius:12px;overflow:hidden;border:1px solid #e6e6e6;">
            <iframe src="{{ $pageSettings->contact_map_embed }}" width="100%" height="380" style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    @endif
</section>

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

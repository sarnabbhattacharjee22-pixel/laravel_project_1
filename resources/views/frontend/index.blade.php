@extends('frontend.layout')

@section('body_class', 'bg-white')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/index_responsive.css') }}">
@endpush

@section('content')

<!-- ============================================== -->
    <!-- NEWSLETTER POPUP MODAL -->
    <!-- ============================================== -->
    <div id="newsletter-modal" class="popup-overlay align-items-center justify-content-center">
        <!-- Removed p-2 padding and added overflow-hidden so the image sits flush -->
        <div class="bg-white rounded-4 shadow-lg position-relative overflow-hidden" style="max-width: 850px; width: 90%; min-height: 400px;">
            
            <button class="btn border-0 position-absolute top-0 end-0 m-3 fs-5 z-3 text-dark shadow-none p-0" style="line-height: 1;" onclick="closePopup()">
                <i class="bi bi-x-lg"></i>
            </button>
            <table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="45%" align="left" valign="top" class="d-none d-lg-table-cell">
                        <img src="{{ asset('frontend/assets/popup-bg.jpg') }}" width="100%" height="100%" alt="Newsletter" style="object-fit: cover; min-height: 400px;">
                    </td>
                    
                    <td width="55%" align="center" valign="middle" class="p-5 text-center bg-white">
                        <h2 class="fw-bold mb-3 text-dark display-6" style="font-size: 2.2rem;">Subcribe to Our<br>Newsletter</h2>
                        <p class="text-muted font-sm mb-4 lh-lg px-3">Subscribe to our newsletter and Save your <span class="text-warning fw-bold">20% money</span> with discount code today.</p>
                        
                        <div class="newsletter-capsule mb-4 mx-auto shadow-sm" style="max-width: 380px;">
                            <input type="email" placeholder="Enter your email" class="text-muted font-sm">
                            <button class="btn btn-success fw-bold px-4 border-0 shadow-none">Subscribe</button>
                        </div>
                        
                        <label class="font-sm text-muted cursor-pointer d-flex align-items-center justify-content-center gap-2">
                            <input type="checkbox" class="form-check-input shadow-none m-0 border-secondary"> Do not show this window
                        </label>
                    </td>
                </tr>
            </table>
        </div>
    </div>
<!-- ============================================== -->
    <!-- TOP BAR -->
    <!-- ============================================== -->
    <div class="top-bar py-2 text-muted border-bottom">
        <div class="container d-flex justify-content-center justify-content-lg-between align-items-center font-sm">
            <!-- Hidden on mobile, visible on desktop -->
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
    <!-- DESKTOP HEADER -->
    <!-- ============================================== -->
    <div class="d-none d-lg-block">
        <div id="dynamic-header-wrapper" class="bg-white position-relative z-3 shadow-sm">
            
            <!-- LAYOUT 1: DEFAULT -->
            <nav id="header-layout-default" class="navbar navbar-expand-lg py-3 d-block">
                <div class="container d-flex justify-content-between align-items-center position-relative">
                    <div class="collapse navbar-collapse">
                        <ul class="navbar-nav fw-medium gap-3">
                            <li class="nav-item dropdown"><a class="nav-link text-success fw-bold" href="#" role="button" data-bs-toggle="dropdown">Home <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item text-success fw-bold" href="{{ route('frontend.home') }}">Home 1</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted" href="#" role="button" data-bs-toggle="dropdown">Shop <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.shop') }}">Vegetables</a></li><li><a class="dropdown-item" href="{{ route('frontend.shop2') }}">Fresh Fruit</a></li></ul></li>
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

@include('frontend.partials.dynamic-home')

<footer class="footer-section position-relative pt-5 pb-3 bg-dark overflow-hidden">
        
        <!-- Floating Background Assets -->
        <img src="{{ asset('frontend/assets/footer-brush-left.png') }}" class="position-absolute top-0 start-0 h-100 z-0" style="opacity: 0.1;" alt="">
        <img src="{{ asset('frontend/assets/footer-leaf-bl.png') }}" class="position-absolute z-2" style="bottom: 25%; left: 4%; width: 45px;" alt="">
        <img src="{{ asset('frontend/assets/footer-veg-right.png') }}" class="position-absolute top-0 end-0 h-100 z-0" style="opacity: 0.1;" alt="">

        <div class="container position-relative z-1 pt-4">
            <div class="row g-4 mb-3">
                
                <!-- Col 1: Logo, Text, & Socials -->
                <div class="col-lg-3 pe-lg-4">
                    <img src="{{ asset('frontend/assets/logo-white.png') }}" width="140" class="mb-4" alt="Ecobazar">
                    <p class="text-white-50 font-sm mb-4 lh-lg">Morbi cursus porttitor enim lobortis molestie. Duis gravida turpis dui, eget bibendum magn.</p>
                    
<!-- Dynamic Social Icons (Images) -->
                    <div class="d-flex gap-1">
                        <a href="#" class="footer-social-btn">
                            <img src="{{ asset('frontend/assets/icon-facebook.png') }}" alt="Facebook">
                        </a>
                        <a href="#" class="footer-social-btn">
                            <img src="{{ asset('frontend/assets/icon-twitter.png') }}" alt="Twitter">
                        </a>
                        <a href="#" class="footer-social-btn">
                            <img src="{{ asset('frontend/assets/icon-pinterest.png') }}" alt="Pinterest">
                        </a>
                        <a href="#" class="footer-social-btn">
                            <img src="{{ asset('frontend/assets/icon-instagram.png') }}" alt="Instagram">
                        </a>
                    </div>
                </div>
                
                <!-- Col 2: My Account -->
                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-3">My Account</h6>
                    <div style="width: 35px; height: 2px; background-color: #00B207; margin-bottom: 1.5rem;"></div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">My Account</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Order History</a></li>
                        <!-- Matched template spelling exactly -->
                        <li class="mb-3"><a href="{{ route('frontend.cart') }}" class="text-white-50 text-decoration-none font-sm hover-success">Shoping Cart</a></li>
                        <li class="mb-0"><a href="{{ route('frontend.wishlist') }}" class="text-white-50 text-decoration-none font-sm hover-success">Wishlist</a></li>
                    </ul>
                </div>

                <!-- Col 3: Helps -->
                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-3">Helps</h6>
                    <div style="width: 35px; height: 2px; background-color: #00B207; margin-bottom: 1.5rem;"></div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="{{ route('frontend.contact') }}" class="text-white-50 text-decoration-none font-sm hover-success">Contact</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Faqs</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Terms & Condition</a></li>
                        <li class="mb-0"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Col 4: Proxy -->
                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-3">Proxy</h6>
                    <div style="width: 35px; height: 2px; background-color: #00B207; margin-bottom: 1.5rem;"></div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="{{ route('frontend.about') }}" class="text-white-50 text-decoration-none font-sm hover-success">About</a></li>
                        <li class="mb-3"><a href="{{ route('frontend.shop') }}" class="text-white-50 text-decoration-none font-sm hover-success">Shop</a></li>
                        <li class="mb-3"><a href="{{ route('frontend.product') }}" class="text-white-50 text-decoration-none font-sm hover-success">Product</a></li>
                        <li class="mb-0"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Track Order</a></li>
                    </ul>
                </div>

                <!-- Col 5: Download Mobile App -->
                <div class="col-lg-3">
                    <h6 class="text-white fw-medium mb-3">Download Mobile App</h6>
                    <div style="width: 35px; height: 2px; background-color: #00B207; margin-bottom: 1.5rem;"></div>
                    
                    <table border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="left" valign="top" class="pe-2">
                                <a href="#"><img src="{{ asset('frontend/assets/badge-app-store.png') }}" height="40" alt="App Store"></a>
                            </td>
                            <td align="left" valign="top">
                                <a href="#"><img src="{{ asset('frontend/assets/badge-google-play.png') }}" height="40" alt="Google Play"></a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mt-5 mb-4">
                <tr><td height="1" bgcolor="#333333"></td></tr>
            </table>

            <!-- Bottom Copyright & Payments -->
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
        <div class="p-4 border-bottom border-light-subtle d-flex justify-content-between align-items-center"><h5 class="fw-bold m-0 text-dark">Shopping Cart (<span id="popup-cart-count">0</span>)</h5><button class="btn btn-light rounded-circle bg-transparent border-0 p-1 fs-5 shadow-none" onclick="closeCart()"><i class="bi bi-x"></i></button></div>
        <div id="popup-cart-list" class="p-4 flex-grow-1 overflow-auto"></div>
        <div class="p-4 bg-white border-top">
            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-4"><tr><td align="left" valign="middle" class="font-sm text-dark">Total:</td><td align="right" valign="middle" class="fw-bold text-dark fs-5" id="popup-cart-total">$0.00</td></tr></table>
            <a href="{{ route('frontend.checkout') }}" class="btn btn-success rounded-pill fw-bold w-100 py-3 mb-3 d-block text-center text-decoration-none border-0 shadow-none">Checkout</a>
            <a href="{{ route('frontend.cart') }}" class="btn btn-light bg-success-light text-success rounded-pill fw-bold w-100 py-3 shadow-none d-block text-center text-decoration-none border-0">Go To Cart</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/ecommerce_app.js') }}"></script> 
    <script src="{{ asset('frontend/main_script.js') }}"></script>

@endsection

@extends('frontend.layout')

@section('body_class', 'bg-white')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/cart_style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/cart_responsive.css') }}">
@endpush

@section('content')
<!-- ============================================== -->
    <!-- TOP BAR -->
    <!-- ============================================== -->
    <div class="top-bar py-2 text-muted border-bottom" style="background-color: #333333;">
        <div class="container d-flex justify-content-center justify-content-lg-between align-items-center font-sm text-white-50">
            <span class="d-none d-lg-flex align-items-center gap-1">
                <img src="{{ asset('frontend/assets/icon-gps.png') }}" alt="Location" width="14" style="filter: brightness(0) invert(1); opacity: 0.7;"> 
                Store Location: Lincoln- 344, Illinois, Chicago, USA
            </span>
            <div class="d-flex gap-3 text-white-50">
                <div class="dropdown"><span class="dropdown-toggle cursor-pointer" role="button" data-bs-toggle="dropdown">Eng </span><ul class="dropdown-menu shadow-sm border-0 mt-2 font-sm"><li><a class="dropdown-item" href="#">Eng</a></li></ul></div>
                <div class="dropdown"><span class="dropdown-toggle cursor-pointer" role="button" data-bs-toggle="dropdown">USD </span><ul class="dropdown-menu shadow-sm border-0 mt-2 font-sm"><li><a class="dropdown-item" href="#">USD</a></li></ul></div>
                <span>|</span>
                <span class="cursor-pointer">@auth<a href="{{ route('dashboard') }}" style="color:inherit;text-decoration:none;">Dashboard</a>@else<a href="{{ route('login') }}" style="color:inherit;text-decoration:none;">Sign In</a> / <a href="{{ route('register') }}" style="color:inherit;text-decoration:none;">Sign Up</a>@endauth</span>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- DESKTOP HEADER -->
    <!-- ============================================== -->
    <div class="d-none d-lg-block">
        <div id="dynamic-header-wrapper" class="bg-white position-relative z-3 shadow-sm">
            
            <!-- LAYOUT 1: DEFAULT -->
            <div id="header-layout-default" class="d-block">
                <div class="header-middle py-4 bg-white border-bottom">
                    <div class="container">
                        <div class="row align-items-center">
                            <!-- Left: Logo -->
                            <div class="col-lg-3">
                                <a href="{{ route('frontend.home') }}"><img src="{{ asset('frontend/assets/logo.png') }}" alt="Ecobazar" height="40"></a>
                            </div>
                            
                            <!-- Center: Capsule Search Bar -->
                            <div class="col-lg-6">
                                <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border border-light-subtle rounded bg-white overflow-hidden hover-border-green shadow-sm" style="border-collapse: separate; padding: 4px;">
                                    <tr>
                                        <td width="45" align="center" valign="middle" class="ps-3 cursor-pointer">
                                            <img src="{{ asset('frontend/assets/searchicon.png') }}" width="20" alt="Search">
                                        </td>
                                        <td align="left" valign="middle">
                                            <input type="text" placeholder="Search" class="form-control border-0 shadow-none w-100 font-sm bg-transparent" style="outline: none; padding-left: 5px;">
                                        </td>
                                        <td width="110" align="right" valign="middle" class="pe-1">
                                            <button class="btn btn-success border-0 rounded fw-bold w-100 font-sm text-white shadow-none" style="padding-top: 10px; padding-bottom: 10px;">Search</button>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Right: Cart & Wishlist -->
                            <div class="col-lg-3">
                                <table border="0" cellpadding="0" cellspacing="0" align="right">
                                    <tr>
                                        <td align="center" valign="middle" class="px-3 cursor-pointer position-relative" onclick="window.location.href='{{ route('frontend.wishlist') }}'">
                                            <img src="{{ asset('frontend/assets/wishlist.png') }}" width="26" alt="Wishlist">
                                            <span class="position-absolute top-0 start-190 translate-middle badge rounded-pill bg-success wishlist-badge" style="font-size:0.6rem; padding:0.35em 0.5em; right: -2px;">0</span>
                                        </td>
                                        <td width="1" bgcolor="#E6E6E6" height="30" class="mx-2"></td>
                                        <td align="center" valign="middle" class="px-2 cursor-pointer position-relative" onclick="openCart()">
                                            <img src="{{ asset('frontend/assets/Cart.png') }}" width="26" alt="Cart">
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success cart-badge" style="font-size:0.6rem; padding:0.35em 0.5em;">0</span>
                                        </td>
                                        <td align="left" valign="middle" class="ps-2 cursor-pointer" onclick="openCart()">
                                            <table border="0" cellpadding="0" cellspacing="0">
                                                <tr><td class="font-sm text-muted lh-1 pt-1" style="font-size: 11px;">Shopping cart:</td></tr>
                                                <tr><td class="fw-bold text-dark lh-1 pb-1 header-cart-total font-sm">$0.00</td></tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Bar -->
                <nav class="navbar navbar-expand-lg bg-white py-3 border-bottom">
                    <div class="container d-flex justify-content-between align-items-center">
                        <ul class="navbar-nav fw-medium gap-3">
                            <li class="nav-item dropdown">
                                <a class="nav-link text-muted" href="#" role="button" data-bs-toggle="dropdown">Home <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a>
                                <ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.home') }}">Home 1</a></li></ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link text-muted" href="#" role="button" data-bs-toggle="dropdown">Shop <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a>
                                <ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.shop') }}">Vegetables</a></li><li><a class="dropdown-item" href="{{ route('frontend.shop2') }}">Fresh Fruit</a></li></ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link text-success fw-bold" href="#" role="button" data-bs-toggle="dropdown">Pages <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a>
                                <ul class="dropdown-menu shadow-sm border-0 mt-2">
                                    <li><a class="dropdown-item text-success fw-bold" href="{{ route('frontend.cart') }}">Shopping Cart</a></li>
                                    <li><a class="dropdown-item" href="{{ route('frontend.checkout') }}">Checkout</a></li>
                                    <li><a class="dropdown-item" href="{{ route('frontend.wishlist') }}">Wishlist</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link text-muted" href="{{ route('frontend.blog') }}" role="button" data-bs-toggle="dropdown">Blog <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a>
                                <ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="#">Blog Grid</a></li></ul>
                            </li>
                            <li class="nav-item"><a class="nav-link text-muted" href="{{ route('frontend.about') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link text-muted" href="{{ route('frontend.contact') }}">Contact Us</a></li>
                        </ul>
<a href="tel:2195550114" class="fw-medium text-dark text-decoration-none d-flex align-items-center">
    <img src="{{ asset('frontend/assets/teli_phone.png') }}" height="20" class="me-2" alt="Phone">(219) 555-0114
</a>
                    </div>
                </nav>
            </div>

            <!-- LAYOUT 2: SEARCH ACTIVE -->
            <div id="header-layout-search" class="d-none">
                <div class="header-middle py-4 bg-white border-bottom">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-3"><a href="{{ route('frontend.home') }}"><img src="{{ asset('frontend/assets/logo.png') }}" alt="Ecobazar" height="40"></a></div>
                            <div class="col-lg-6">
                                <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border border-light-subtle rounded bg-white overflow-hidden hover-border-green shadow-sm" style="border-collapse: separate; padding: 4px;">
                                    <tr>
                                        <td width="45" align="center" valign="middle" class="ps-3 cursor-pointer" onclick="toggleHeaderLayout()"><img src="{{ asset('frontend/assets/searchicon.png') }}" width="20" alt="Search"></td>
                                        <td align="left" valign="middle"><input type="text" placeholder="Search" class="form-control border-0 shadow-none w-100 font-sm bg-transparent" autofocus style="outline: none; padding-left: 5px;"></td>
                                        <td width="110" align="right" valign="middle" class="pe-1"><button class="btn btn-success border-0 rounded fw-bold w-100 font-sm text-white shadow-none" style="padding-top: 10px; padding-bottom: 10px;">Search</button></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-3">
                                <table border="0" cellpadding="0" cellspacing="0" align="right">
                                    <tr>
                                        <td align="center" valign="middle" class="px-2 cursor-pointer position-relative" onclick="window.location.href='{{ route('frontend.wishlist') }}'"><img src="{{ asset('frontend/assets/wishlist.png') }}" width="26" alt="Wishlist"><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success wishlist-badge">0</span></td>
                                        <td width="1" bgcolor="#E6E6E6" height="30" class="mx-2"></td>
                                        <td align="center" valign="middle" class="px-2 cursor-pointer position-relative" onclick="openCart()"><img src="{{ asset('frontend/assets/Cart.png') }}" width="26" alt="Cart"><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success cart-badge">0</span></td>
                                        <td align="left" valign="middle" class="ps-2 cursor-pointer" onclick="openCart()"><table border="0" cellpadding="0" cellspacing="0"><tr><td class="font-sm text-muted lh-1 pt-1" style="font-size: 11px;">Shopping cart:</td></tr><tr><td class="fw-bold text-dark lh-1 pb-1 header-cart-total font-sm">$0.00</td></tr></table></td>
                                        <td align="center" valign="middle" class="ps-3 cursor-pointer"><a href="{{ auth()->check() ? route('dashboard') : route('login') }}" title="{{ auth()->check() ? 'Dashboard' : 'Login / Register' }}" style="display:inline-flex;align-items:center;"><img src="{{ asset('frontend/assets/profile.png') }}" width="24" alt="Profile"></a></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="navbar navbar-expand-lg bg-white py-3 border-bottom">
                    <div class="container d-flex justify-content-between align-items-center">
                        <ul class="navbar-nav fw-medium gap-3 flex-row">
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="#" role="button" data-bs-toggle="dropdown">Home <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.home') }}">Home 1</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="#" role="button" data-bs-toggle="dropdown">Shop <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.shop') }}">Vegetables</a></li><li><a class="dropdown-item" href="{{ route('frontend.shop2') }}">Fresh Fruit</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-success fw-bold px-0" href="#" role="button" data-bs-toggle="dropdown">Pages <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item text-success fw-bold" href="{{ route('frontend.cart') }}">Shopping Cart</a></li><li><a class="dropdown-item" href="{{ route('frontend.checkout') }}">Checkout</a></li><li><a class="dropdown-item" href="{{ route('frontend.wishlist') }}">Wishlist</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="{{ route('frontend.blog') }}" role="button" data-bs-toggle="dropdown">Blog <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="#">Blog Grid</a></li></ul></li>
                            <li class="nav-item"><a class="nav-link text-muted px-0" href="{{ route('frontend.about') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link text-muted px-0" href="{{ route('frontend.contact') }}">Contact Us</a></li>
                        </ul>
                        <div class="d-flex align-items-center gap-2 z-1">
                            <span class="fw-medium text-dark d-flex align-items-center"><img src="{{ asset('frontend/assets/teli_phone.png') }}" height="20" class="me-2" alt="Phone">(219) 555-0114</span>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- MOBILE HEADER & OFFCANVAS -->
    <!-- ============================================== -->
    <div class="d-lg-none bg-white py-3 border-bottom shadow-sm position-relative z-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div style="width: 26px;"></div> <!-- Spacer -->
            <a href="{{ route('frontend.home') }}" class="m-0"><img src="{{ asset('frontend/assets/logo.png') }}" alt="Ecobazar" height="32"></a>
            <button class="btn border-0 p-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <img src="{{ asset('frontend/assets/menuicon.png') }}" width="26" alt="Menu">
            </button>
        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header border-bottom py-3">
            <img src="{{ asset('frontend/assets/logo.png') }}" height="32" alt="Ecobazar">
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"></button>
        </div>
        
        <div class="offcanvas-body d-flex flex-column pt-4 align-items-center">
            
            <div class="w-100 mb-4">
                <div class="d-flex align-items-center gap-2 cursor-pointer justify-content-center" id="mobileSearchTrigger" onclick="toggleMobileSearch()">
                    <img src="{{ asset('frontend/assets/searchicon.png') }}" width="22" alt="Search">
                    <span class="fw-bold text-dark fs-5">Search</span>
                </div>

                <div id="mobileSearchBar" class="d-none mt-2">
                    <div class="input-group border border-success rounded overflow-hidden">
                        <input type="text" class="form-control border-0 shadow-none font-sm" placeholder="Search products...">
                        <button class="btn btn-success rounded-0 px-3"><img src="{{ asset('frontend/assets/searchicon.png') }}" width="16" style="filter:brightness(0) invert(1);"></button>
                        <button class="btn btn-light rounded-0 px-3 border-start" onclick="toggleMobileSearch()"><i class="bi bi-x-lg text-dark"></i></button>
                    </div>
                </div>
            </div>

            <ul class="navbar-nav fw-medium gap-3 mb-4 fs-5 w-100 align-items-center text-center" id="mobileNavLinks">
                <li class="nav-item"><a class="nav-link text-dark p-0" href="{{ route('frontend.home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link text-dark p-0" href="{{ route('frontend.shop') }}">Shop</a></li>
                <li class="nav-item"><a class="nav-link text-success fw-bold p-0" href="#">Pages</a></li>
                <li class="nav-item"><a class="nav-link text-dark p-0" href="{{ route('frontend.blog') }}">Blog</a></li>
                <li class="nav-item"><a class="nav-link text-dark p-0" href="{{ route('frontend.about') }}">About Us</a></li>
            </ul>

            <div id="mobileBottomIcons" class="d-flex flex-column gap-4 border-top pt-4 mb-4 w-100 align-items-center mt-auto">
                <div class="d-flex align-items-center gap-3 cursor-pointer" onclick="window.location.href='{{ route('frontend.wishlist') }}'">
                    <div class="position-relative">
                        <img src="{{ asset('frontend/assets/wishlist.png') }}" width="26" alt="Wishlist">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success wishlist-badge" style="font-size:0.65rem;">0</span>
                    </div>
                    <span class="text-dark fw-medium fs-5">Wishlist</span>
                </div>
                
                <div class="d-flex align-items-center gap-3 cursor-pointer" onclick="openCart(); document.querySelector('#mobileMenu .btn-close').click();">
                    <div class="position-relative">
                        <img src="{{ asset('frontend/assets/Cart.png') }}" width="26" alt="Cart">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success cart-badge" style="font-size:0.65rem;">0</span>
                    </div>
                    <span class="text-dark fw-medium fs-5">Shopping Cart</span>
                </div>
                
                <div class="d-flex align-items-center gap-3 cursor-pointer">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" title="{{ auth()->check() ? 'Dashboard' : 'Login / Register' }}" style="display:inline-flex;align-items:center;"><img src="{{ asset('frontend/assets/profile.png') }}" width="26" alt="Profile"></a>
                    <span class="text-dark fw-medium fs-5">My Account</span>
                </div>
            </div>

            <div class="mt-auto border-top pt-4 pb-2 w-100 d-flex justify-content-center">
                <a href="tel:2195550114" class="text-decoration-none text-dark d-flex align-items-center gap-2 fw-bold fs-5">
                    <img src="{{ asset('frontend/assets/teli_phone.png') }}" height="24" alt="Phone"> (219) 555-0114
                </a>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- BREADCRUMB BANNER -->
    <!-- ============================================== -->
    <section class="breadcrumb-banner py-5 d-flex align-items-center mb-5" style="background: url('/frontend/assets/bg-breadcrumb.jpg') center/cover no-repeat; background-color: #1A1A1A;">
        <div class="container">
            <table border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="left" valign="middle"><a href="{{ route('frontend.home') }}"><img src="{{ asset('frontend/assets/icon-home-white.png') }}" height="18" alt="Home" style="opacity: 0.7;"></a></td>
                    <td align="center" valign="middle" class="px-3"><img src="{{ asset('frontend/assets/icon-arrow-right-white.png') }}" height="10" alt=">" style="opacity: 0.5;"></td>
                    <td align="left" valign="middle" class="text-success fw-bold font-sm">Shopping Cart</td>
                </tr>
            </table>
        </div>
    </section>

    <!-- Main Cart Area -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5 text-dark">My Shopping Cart</h2>
            
            <div class="row gx-5">
                <!-- LEFT COLUMN: Cart Items & Coupon -->
                <div class="col-lg-8 mb-4 mb-lg-0">
                    
                    <div class="cart-table-responsive border border-light-subtle rounded bg-white mb-4 overflow-hidden">
                        <table width="100%" border="0" cellpadding="20" cellspacing="0" style="border-collapse: collapse;">
                            <thead>
                                <tr bgcolor="#FFFFFF">
                                    <td align="left" valign="middle" class="text-muted font-sm text-uppercase fw-medium border-bottom">Product</td>
                                    <td align="left" valign="middle" class="text-muted font-sm text-uppercase fw-medium border-bottom" width="15%">Price</td>
                                    <td align="center" valign="middle" class="text-muted font-sm text-uppercase fw-medium border-bottom" width="20%">Quantity</td>
                                    <td align="left" valign="middle" class="text-muted font-sm text-uppercase fw-medium border-bottom" width="15%">Subtotal</td>
                                    <td width="5%" class="border-bottom"></td>
                                </tr>
                            </thead>

                            <!-- DYNAMIC INJECTION TARGET  -->
                            <tbody id="cart-container">
                                
                            </tbody>
                            
                            <tfoot>
                                <tr>
                                    <td colspan="5" align="left" valign="middle" class="py-3 px-4">
                                        <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td align="left" valign="middle">
                                                    <a href="{{ route('frontend.shop') }}" class="btn btn-light rounded-pill px-4 py-2 border bg-light text-dark fw-bold font-sm shadow-none text-decoration-none">Return to shop</a>
                                                </td>
                                                <td align="right" valign="middle">
                                                    <button onclick="renderCartPage()" class="btn btn-light rounded-pill px-4 py-2 border bg-light text-dark fw-bold font-sm shadow-none">Update Cart</button>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Coupon Code Area  -->
                    <div class="border border-light-subtle rounded p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white mt-4">
                        <span class="text-dark fw-bold pe-md-4 fs-5 mb-3 mb-md-0 text-nowrap">Coupon Code</span>
                        
                        <!-- Pill Container Table -->
                        <table width="100%" border="0" cellpadding="4" cellspacing="0" class="border border-light-subtle rounded-pill bg-white overflow-hidden flex-grow-1" style="max-width: 600px;">
                            <tr>
                                <td align="left" valign="middle" class="px-4">
                                    <input type="text" placeholder="Enter code" class="font-sm text-muted w-100 border-0 bg-transparent shadow-none" style="outline:none;">
                                </td>
                                <td align="right" valign="middle" width="180">
                                    <button class="btn btn-dark rounded-pill fw-bold w-100 py-2 text-white border-0 shadow-none">Apply Coupon</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Cart Totals -->
                <div class="col-lg-4">
                    <div class="card border border-light-subtle rounded p-4 bg-white shadow-none">
                        <h5 class="fw-bold text-dark mb-4">Cart Total</h5>
                        
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-4">
                            <tr>
                                <td align="left" valign="middle" class="font-sm text-dark border-bottom py-3">Subtotal:</td>
                                <td align="right" valign="middle" class="font-sm text-dark fw-bold border-bottom py-3" id="cart-subtotal">$0.00</td>
                            </tr>
                            <tr>
                                <td align="left" valign="middle" class="font-sm text-dark border-bottom py-3">Shipping:</td>
                                <td align="right" valign="middle" class="font-sm text-dark fw-bold border-bottom py-3">Free</td>
                            </tr>
                            <tr>
                                <td align="left" valign="middle" class="text-dark pt-4 fs-5">Total:</td>
                                <td align="right" valign="middle" class="text-dark fw-bold pt-4 fs-5" id="cart-total">$0.00</td>
                            </tr>
                        </table>
                        <a href="{{ route('frontend.checkout') }}" class="btn btn-success rounded-pill fw-bold w-100 py-3 fs-6 d-block text-center text-decoration-none">Proceed to checkout</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- NEWSLETTER BANNER -->
    <section class="newsletter-banner py-5 bg-light border-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <h4 class="fw-bold mb-1 text-dark">Subcribe our Newsletter</h4>
                    <p class="text-muted font-sm mb-0 lh-base">Pellentesque eu nibh eget mauris congue mattis mattis nec tellus. Phasellus imperdiet elit eu magna.</p>
                </div>
                <div class="col-lg-5 mt-3 mt-lg-0">
                    <!-- Perfect Capsule Newsletter -->
                    <div class="newsletter-capsule shadow-sm">
                        <input type="email" placeholder="Your email address" class="text-muted font-sm">
                        <button class="btn btn-success fw-bold">Subscribe</button>
                    </div>
                </div>
                <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">
                    <table border="0" cellpadding="0" cellspacing="0" align="right">
                        <tr>
                            <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-facebook.png') }}" class="social-img" alt="Facebook" style="filter: brightness(0); opacity: 0.8;"></a></td>
                            <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-twitter.png') }}" class="social-img" alt="Twitter" style="filter: brightness(0); opacity: 0.8;"></a></td>
                            <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-pinterest.png') }}" class="social-img" alt="Pinterest" style="filter: brightness(0); opacity: 0.8;"></a></td>
                            <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-instagram.png') }}" class="social-img" alt="Instagram" style="filter: brightness(0); opacity: 0.8;"></a></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- DARK FOOTER -->
    <footer class="footer-section position-relative pt-5 pb-3 bg-dark">
        <div class="container position-relative z-1 pt-4">
            <div class="row g-4 mb-3 pb-4 border-bottom border-secondary">
                <div class="col-lg-4 pe-lg-5">
                    <img src="{{ asset('frontend/assets/logo-white.png') }}" width="140" class="mb-4" alt="Ecobazar">
                    <p class="text-white-50 font-sm mb-4 lh-lg">Morbi cursus porttitor enim lobortis molestie. Duis gravida turpis dui, eget bibendum magna congue nec.</p>
                    <table border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="left" valign="top" class="pe-2">
                                <a href="tel:2195550114" class="text-white text-decoration-none fw-medium" style="border-bottom: 2px solid #00B207; padding-bottom: 2px;">(219) 555-0114</a>
                            </td>
                            <td align="left" valign="middle" class="text-white-50 px-2 font-sm">or</td>
                            <td align="left" valign="top" class="ps-2">
                                <a href="mailto:Proxy@gmail.com" class="text-white text-decoration-none fw-medium" style="border-bottom: 2px solid #00B207; padding-bottom: 2px;">Proxy@gmail.com</a>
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

                <div class="col-lg-2">
                    <h6 class="text-white fw-medium mb-4">Categories</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Fruit & Vegetables</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Meat & Fish</a></li>
                        <li class="mb-3"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Bread & Bakery</a></li>
                        <li class="mb-0"><a href="#" class="text-white-50 text-decoration-none font-sm hover-success">Beauty & Health</a></li>
                    </ul>
                </div>
            </div>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/ecommerce_app.js') }}"></script> 
    <script>
        function toggleHeaderLayout() {
            const defaultLayout = document.getElementById('header-layout-default');
            const searchLayout = document.getElementById('header-layout-search');
            if (defaultLayout && searchLayout) {
                if (defaultLayout.classList.contains('d-block')) {
                    defaultLayout.classList.replace('d-block', 'd-none');
                    searchLayout.classList.replace('d-none', 'd-block');
                } else {
                    searchLayout.classList.replace('d-block', 'd-none');
                    defaultLayout.classList.replace('d-none', 'd-block');
                }
            }
        }

        function toggleMobileSearch() {
            const trigger = document.getElementById('mobileSearchTrigger');
            const searchBar = document.getElementById('mobileSearchBar');
            const navLinks = document.getElementById('mobileNavLinks');
            const bottomIcons = document.getElementById('mobileBottomIcons');
            if (searchBar && trigger && navLinks) {
                if (searchBar.classList.contains('d-none')) {
                    searchBar.classList.remove('d-none');
                    trigger.classList.add('d-none');
                    navLinks.classList.add('d-none');
                    if (bottomIcons) {
                        bottomIcons.classList.remove('border-top', 'pt-4', 'mb-4');
                        bottomIcons.classList.add('my-auto');
                    }
                } else {
                    searchBar.classList.add('d-none');
                    trigger.classList.remove('d-none');
                    navLinks.classList.remove('d-none');
                    if (bottomIcons) {
                        bottomIcons.classList.remove('my-auto');
                        bottomIcons.classList.add('border-top', 'pt-4', 'mb-4');
                    }
                }
            }
        }
    </script>
@endsection

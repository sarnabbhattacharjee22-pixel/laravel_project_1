@extends('frontend.layout')

@section('body_class', 'bg-white')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/product1_style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/product1_responsive.css') }}">
@endpush

@section('content')
<!-- ============================================== -->
    <!-- TOP BAR -->
    <!-- ============================================== -->
    <div class="top-bar py-2 text-muted border-bottom" style="background-color: #F7F7F7;">
        <div class="container d-flex justify-content-center justify-content-lg-between align-items-center font-sm">
            <span class="d-none d-lg-flex align-items-center gap-1">
                <img src="{{ asset('frontend/assets/icon-gps.png') }}" alt="Location" width="14"> Store Location: Lincoln- 344, Illinois, Chicago, USA
            </span>
            <div class="d-flex gap-3">
                <div class="dropdown"><span class="dropdown-toggle cursor-pointer" role="button" data-bs-toggle="dropdown">Eng <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></span><ul class="dropdown-menu shadow-sm border-0 mt-2 font-sm"><li><a class="dropdown-item" href="#">Eng</a></li></ul></div>
                <div class="dropdown"><span class="dropdown-toggle cursor-pointer" role="button" data-bs-toggle="dropdown">USD <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i></span><ul class="dropdown-menu shadow-sm border-0 mt-2 font-sm"><li><a class="dropdown-item" href="#">USD</a></li></ul></div>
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

            <!-- LAYOUT 2: SEARCH ACTIVE -->
            <div id="header-layout-search" class="d-none">
                <div class="header-middle py-4 bg-white border-bottom">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-3"><a href="{{ route('frontend.home') }}"><img src="{{ asset('frontend/assets/logo.png') }}" alt="Ecobazar" height="40"></a></div>
<div class="col-lg-6">
                                <!-- Re-styled Search Bar to match Template perfectly -->
                                <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border border-light-subtle rounded bg-white overflow-hidden hover-border-green shadow-sm" style="border-collapse: separate; padding: 4px;">
                                    <tr>
                                        <!-- Search Icon -->
                                        <td width="45" align="center" valign="middle" class="ps-3 cursor-pointer" onclick="toggleHeaderLayout()">
                                            <img src="{{ asset('frontend/assets/searchicon.png') }}" width="20" alt="Search">
                                        </td>
                                        
                                        <!-- Input Field -->
                                        <td align="left" valign="middle">
                                            <input type="text" placeholder="Search" class="form-control border-0 shadow-none w-100 font-sm bg-transparent" autofocus style="outline: none; padding-left: 5px;">
                                        </td>
                                        
                                        <!-- Distinct Green Button -->
                                        <td width="110" align="right" valign="middle" class="pe-1">
                                            <button class="btn btn-success border-0 rounded fw-bold w-100 font-sm text-white shadow-none" style="padding-top: 10px; padding-bottom: 10px;">Search</button>
                                        </td>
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
                <nav class="navbar navbar-expand-lg bg-white py-3">
                    <div class="container d-flex justify-content-between align-items-center">
                        <ul class="navbar-nav fw-medium gap-3 flex-row">
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="#" role="button" data-bs-toggle="dropdown">Home <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.home') }}">Home 1</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="#" role="button" data-bs-toggle="dropdown">Shop <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.shop') }}">Vegetables</a></li><li><a class="dropdown-item" href="{{ route('frontend.shop2') }}">Fresh Fruit</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="#" role="button" data-bs-toggle="dropdown">Pages <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="{{ route('frontend.cart') }}">Shopping Cart</a></li><li><a class="dropdown-item" href="{{ route('frontend.checkout') }}">Checkout</a></li><li><a class="dropdown-item" href="{{ route('frontend.wishlist') }}">Wishlist</a></li></ul></li>
                            <li class="nav-item dropdown"><a class="nav-link text-muted px-0" href="#" role="button" data-bs-toggle="dropdown">Blog <img src="{{ asset('frontend/assets/smalldownarrow.png') }}" width="10" class="ms-1" alt="v"></a><ul class="dropdown-menu shadow-sm border-0 mt-2"><li><a class="dropdown-item" href="#">Blog Grid</a></li></ul></li>
                            <li class="nav-item"><a class="nav-link text-muted px-0" href="{{ route('frontend.about') }}">About Us</a></li>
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
                <li class="nav-item"><a class="nav-link text-dark p-0" href="#">Pages</a></li>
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
                    <td align="left" valign="middle">
                        <a href="{{ route('frontend.home') }}"><img src="{{ asset('frontend/assets/icon-home-white.png') }}" height="18" alt="Home" style="opacity: 0.7;"></a>
                    </td>
                    <td align="center" valign="middle" class="px-3">
                        <img src="{{ asset('frontend/assets/icon-arrow-right-white.png') }}" height="10" alt=">" style="opacity: 0.5;">
                    </td>
                    <td align="left" valign="middle" class="text-white-50 font-sm">Category</td>
                    <td align="center" valign="middle" class="px-3">
                        <img src="{{ asset('frontend/assets/icon-arrow-right-white.png') }}" height="10" alt=">" style="opacity: 0.5;">
                    </td>
                    <td align="left" valign="middle" class="text-white-50 font-sm">Vegetables</td>
                    <td align="center" valign="middle" class="px-3">
                        <img src="{{ asset('frontend/assets/icon-arrow-right-white.png') }}" height="10" alt=">" style="opacity: 0.5;">
                    </td>
                    <td align="left" valign="middle" class="text-success fw-bold font-sm">Chinese Cabbage</td>
                </tr>
            </table>
        </div>
    </section>

    <!-- ============================================== -->
    <!-- PRODUCT OVERVIEW -->
    <!-- ============================================== -->
    <section class="product-overview pb-5 pt-4">
        <div class="container">
            <div class="row gx-5">
                
              <!-- Left: Product Gallery -->
                <div class="col-lg-6 d-flex align-items-start gap-4">
                    <div class="d-flex flex-column gap-2 text-center position-relative" style="width: 80px;">
                        <!-- Up Arrow -->
                        <i class="bi bi-chevron-up text-muted cursor-pointer fs-5" onclick="scrollThumbs(-1)"></i>
                        <div id="thumb-container" style="max-height: 380px; overflow-y: hidden; display: flex; flex-direction: column; gap: 12px; padding: 2px;">
                            <img src="{{ asset('frontend/assets/cabbage-thumb-1.png') }}" class="img-fluid border border-success border-2 rounded p-1 cursor-pointer thumb-img active-thumb" onclick="changeMainImage(this, 'assets/cabbage-main.png')" alt="Thumb" draggable="false">
                            <img src="{{ asset('frontend/assets/cabbage-thumb-2.png') }}" class="img-fluid border border-light-subtle rounded p-1 cursor-pointer thumb-img" onclick="changeMainImage(this, 'assets/cabbage-main.png')" alt="Thumb" draggable="false">
                            <img src="{{ asset('frontend/assets/cabbage-thumb-3.png') }}" class="img-fluid border border-light-subtle rounded p-1 cursor-pointer thumb-img" onclick="changeMainImage(this, 'assets/cabbage-main.png')" alt="Thumb" draggable="false">
                            <img src="{{ asset('frontend/assets/cabbage-thumb-4.png') }}" class="img-fluid border border-light-subtle rounded p-1 cursor-pointer thumb-img" onclick="changeMainImage(this, 'assets/cabbage-main.png')" alt="Thumb" draggable="false">
                        </div>

                        <!-- Down Arrow -->
                        <i class="bi bi-chevron-down text-muted cursor-pointer fs-5" onclick="scrollThumbs(1)"></i>
                    </div>

                    <div class="flex-grow-1 text-center">
                    
                        <div id="zoom-container" style="position: relative; display: inline-block; cursor: zoom-in;">
                            <img id="main-product-img" src="{{ asset('frontend/assets/cabbage-main.png') }}" class="img-fluid" alt="Chinese Cabbage" draggable="false" style="max-width: 100%;">
                        </div>
                    </div>
                </div>

                <!-- Right: Product Info -->
                <div class="col-lg-6 pt-2">
                    <table border="0" cellpadding="0" cellspacing="0" class="mb-2">
                        <tr>
                            <td align="left" valign="middle"><h2 class="fw-bold m-0 pe-3 text-dark">Chinese Cabbage</h2></td>
                            <td align="left" valign="middle"><span class="badge bg-success-light text-success px-2 py-1 fw-medium font-sm">In Stock</span></td>
                        </tr>
                    </table>

                    <table border="0" cellpadding="0" cellspacing="0" class="mb-3">
                        <tr>
                            <td align="left" valign="middle" class="text-warning icon-sm pe-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></td>
                            <td align="left" valign="middle" class="text-muted font-sm pe-3">4 Review</td>
                            <td align="center" valign="middle" width="1" bgcolor="#E6E6E6" height="15"></td>
                            <td align="left" valign="middle" class="text-dark font-sm ps-3"><span class="text-muted">SKU:</span> 2,51,594</td>
                        </tr>
                    </table>

                    <table border="0" cellpadding="0" cellspacing="0" class="mb-4">
                        <tr>
                            <td align="left" valign="middle" class="text-muted text-decoration-line-through fs-5 pe-2">$48.00</td>
                            <td align="left" valign="middle" class="text-success fw-bold fs-3 pe-3">$17.28</td>
                            <td align="left" valign="middle"><span class="badge bg-danger-light text-danger px-2 py-1 fw-medium font-sm">64% Off</span></td>
                        </tr>
                    </table>

                    <!-- BRAND, SHARE & DESCRIPTION  -->
                    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-4">
                        <tr><td height="1" bgcolor="#EAEAEC" colspan="2"></td></tr>
                        <tr>
                            <td align="left" valign="middle" class="py-4">
                                <table border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td class="font-sm text-dark pe-2 fw-medium">Brand:</td>
                                        <td><img src="{{ asset('frontend/assets/brand-farmary.png') }}" height="40" class="border border-light-subtle rounded p-1" alt="Farmary"></td>
                                    </tr>
                                </table>
                            </td>
                            <td align="right" valign="middle" class="py-4">
                                <table border="0" cellpadding="0" cellspacing="0" align="right">
                                    <tr>
                                        <td class="font-sm text-dark pe-3 fw-medium">Share item:</td>
                                        <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-facebook.png') }}" class="social-img" alt="Facebook" style="filter: brightness(0); opacity: 0.8;"></a></td>
                                        <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-twitter.png') }}" class="social-img" alt="Twitter" style="filter: brightness(0); opacity: 0.8;"></a></td>
                                        <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-pinterest.png') }}" class="social-img" alt="Pinterest" style="filter: brightness(0); opacity: 0.8;"></a></td>
                                        <td class="px-1"><a href="#" class="social-share-btn"><img src="{{ asset('frontend/assets/icon-instagram.png') }}" class="social-img" alt="Instagram" style="filter: brightness(0); opacity: 0.8;"></a></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="pb-4">
                                <p class="text-muted font-sm lh-lg mb-0">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Nulla nibh diam, blandit vel consequat nec, ultrices et ipsum. Nulla varius magna a consequat pulvinar.</p>
                            </td>
                        </tr>
                        <tr><td height="1" bgcolor="#EAEAEC" colspan="2"></td></tr>
                    </table>

                    <!-- ADD TO CART ROW -->
                    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-4 add-to-cart-wrapper">
                        <tr>
                            <td width="150" align="left" valign="middle" style="padding-bottom: 8px;">
                                <table width="130" border="0" cellpadding="0" cellspacing="0" class="border border-light-subtle rounded-pill bg-white mx-1 my-1" style="border-collapse: separate; overflow: hidden; height: 52px;">
                                    <tr>
                                        <td align="center" valign="middle" style="padding-left: 6px;">
                                            <button class="btn btn-light rounded-circle shadow-none p-0 font-sm text-dark border-0 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background-color: #F2F2F2;" onclick="changeProductQty(-1)">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                        </td>
                                        <td align="center" valign="middle" class="fw-bold font-sm text-dark px-2" id="product-qty">5</td>
                                        <td align="center" valign="middle" style="padding-right: 6px;">
                                            <button class="btn btn-light rounded-circle shadow-none p-0 font-sm text-dark border-0 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background-color: #F2F2F2;" onclick="changeProductQty(1)">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td align="center" valign="middle" class="px-3" style="padding-bottom: 8px;">
                                <button class="btn btn-success rounded-pill fw-bold w-100 py-3 shadow-sm d-flex align-items-center justify-content-center gap-2" style="height: 52px;" onclick="addCurrentProductToCart()">
                                    Add to Cart <i class="bi bi-bag"></i>
                                </button>
                            </td>
                            <td width="60" align="right" valign="middle" style="padding-bottom: 8px;">
                                <button class="btn btn-light bg-success-light text-success rounded-circle shadow-none d-flex align-items-center justify-content-center border-0" style="width:52px; height:52px;" onclick="addToWishlist('prod_cabbage', 'Chinese Cabbage', 17.28, 'assets/cabbage-main.png')">
                                    <i class="bi bi-heart fs-5"></i>
                                </button>
                            </td>
                        </tr>
                    </table>

                    <!-- Meta Info -->
                    <p class="font-sm mb-2"><span class="text-dark fw-medium pe-1">Category:</span> <span class="text-muted">Vegetables</span></p>
                    <p class="font-sm mb-0"><span class="text-dark fw-medium pe-1">Tag:</span> <span class="text-muted">Vegetables, Healthy, <span class="text-dark text-decoration-underline">Chinese</span>, Cabbage, Green Cabbage</span></p>
                </div>
            </div>
        </div>
    </section>

    <!-- TABS SECTION -->
    <section class="tabs-section py-5 bg-white border-top">
        <div class="container">
            <div class="d-flex justify-content-center gap-4 mb-5 border-bottom border-light-subtle pb-3">
                <button class="btn btn-link text-decoration-none fw-bold fs-5 tab-btn active" onclick="switchTab('desc')">Descriptions</button>
                <button class="btn btn-link text-decoration-none fw-bold fs-5 text-muted tab-btn" onclick="switchTab('info')">Additional Information</button>
                <button class="btn btn-link text-decoration-none fw-bold fs-5 text-muted tab-btn" onclick="switchTab('feedback')">Customer Feedback</button>
            </div>

            <div class="row">
                <div class="col-lg-7 pe-lg-5" id="tab-left-column">
                    <div id="tab-pane-desc" class="tab-pane d-block">
                        <p class="text-muted font-sm lh-lg mb-4">Sed commodo aliquam dui ac porta. Fusce ipsum felis, imperdiet at posuere ac, viverra at mauris. Maecenas tincidunt ligula a sem vestibulum pharetra. Maecenas auctor tortor lacus, nec laoreet nisi porttitor vel. Etiam tincidunt metus vel dui interdum sollicitudin. Mauris sem ante, vestibulum nec orci vitae, aliquam mollis lacus. Sed at condimentum arcu, id molestie tellus. Nulla facilisi. Nam scelerisque vitae justo a convallis. Morbi urna ipsum, placerat quis commodo quis, egestas elementum leo. Donec convallis mollis enim. Aliquam id mi quam. Phasellus nec fringilla elit.</p>
                        <p class="text-muted font-sm lh-lg mb-4">Nulla mauris tellus, feugiat quis pharetra sed, gravida ac dui. Sed iaculis, metus faucibus elementum tincidunt, turpis mi viverra velit, pellentesque tristique neque mi eget nulla. Proin luctus elementum neque et pharetra.</p>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-4">
                            <tr><td width="30" valign="top" class="pt-1 pb-2"><img src="{{ asset('frontend/assets/icon-check-green-circle.png') }}" width="16" alt="Check"></td><td valign="top" class="text-muted font-sm pb-2">100 g of fresh leaves provides.</td></tr>
                            <tr><td width="30" valign="top" class="pt-1 pb-2"><img src="{{ asset('frontend/assets/icon-check-green-circle.png') }}" width="16" alt="Check"></td><td valign="top" class="text-muted font-sm pb-2">Aliquam ac est at augue volutpat elementum.</td></tr>
                            <tr><td width="30" valign="top" class="pt-1 pb-2"><img src="{{ asset('frontend/assets/icon-check-green-circle.png') }}" width="16" alt="Check"></td><td valign="top" class="text-muted font-sm pb-2">Quisque nec enim eget sapien molestie.</td></tr>
                            <tr><td width="30" valign="top" class="pt-1 pb-2"><img src="{{ asset('frontend/assets/icon-check-green-circle.png') }}" width="16" alt="Check"></td><td valign="top" class="text-muted font-sm pb-2">Proin convallis odio volutpat finibus posuere.</td></tr>
                        </table>
                        <p class="text-muted font-sm lh-lg m-0">Cras et diam maximus, accumsan sapien et, sollicitudin velit. Nulla blandit eros non turpis lobortis iaculis at ut massa.</p>
                    </div>

                    <div id="tab-pane-info" class="tab-pane d-none">
                        <table width="100%" border="0" cellpadding="10" cellspacing="0" class="font-sm">
                            <tr><td width="150" align="left" valign="middle" class="text-dark fw-medium">Weight:</td><td align="left" valign="middle" class="text-muted">03</td></tr>
                            <tr><td align="left" valign="middle" class="text-dark fw-medium">Color:</td><td align="left" valign="middle" class="text-muted">Green</td></tr>
                            <tr><td align="left" valign="middle" class="text-dark fw-medium">Type:</td><td align="left" valign="middle" class="text-muted">Organic</td></tr>
                            <tr><td align="left" valign="middle" class="text-dark fw-medium">Category:</td><td align="left" valign="middle" class="text-muted">Vegetables</td></tr>
                            <tr><td align="left" valign="middle" class="text-dark fw-medium">Stock Status:</td><td align="left" valign="middle" class="text-muted">Available (5,413)</td></tr>
                            <tr><td align="left" valign="top" class="text-dark fw-medium">Tags:</td><td align="left" valign="top" class="text-muted">Vegetables, Healthy, <span class="text-dark text-decoration-underline">Chinese</span>, Cabbage, Green Cabbage,</td></tr>
                        </table>
                    </div>

                    <div id="tab-pane-feedback" class="tab-pane d-none">
                        <div class="mb-4 pb-4 border-bottom border-light-subtle">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-2">
                                <tr>
                                    <td width="55" align="left" valign="top"><img src="{{ asset('frontend/assets/avatar-kristin.png') }}" width="40" height="40" class="rounded-circle" alt="Kristin Watson"></td>
                                    <td align="left" valign="middle">
                                        <h6 class="fw-bold mb-1 font-sm text-dark">Kristin Watson</h6>
                                        <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                    </td>
                                    <td align="right" valign="top" class="text-muted font-sm">2 min ago</td>
                                </tr>
                            </table>
                            <p class="text-muted font-sm mb-0">Duis at ullamcorper nulla, eu dictum eros.</p>
                        </div>
                        <div class="mb-4 pb-4 border-bottom border-light-subtle">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-2">
                                <tr>
                                    <td width="55" align="left" valign="top"><img src="{{ asset('frontend/assets/avatar-jane.png') }}" width="40" height="40" class="rounded-circle bg-light" alt="Jane Cooper"></td>
                                    <td align="left" valign="middle">
                                        <h6 class="fw-bold mb-1 font-sm text-dark">Jane Cooper</h6>
                                        <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                    </td>
                                    <td align="right" valign="top" class="text-muted font-sm">30 Apr, 2021</td>
                                </tr>
                            </table>
                            <p class="text-muted font-sm mb-0 lh-lg">Keep the soil evenly moist for the healthiest growth. If the sun gets too hot, Chinese cabbage tends to "bolt" or go to seed; in long periods of heat, some kind of shade may be helpful. Watch out for snails, as they will harm the plants.</p>
                        </div>
                        <div class="mb-4 pb-4 border-bottom border-light-subtle">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-2">
                                <tr>
                                    <td width="55" align="left" valign="top"><img src="{{ asset('frontend/assets/avatar-jacob.png') }}" width="40" height="40" class="rounded-circle" alt="Jacob Jones"></td>
                                    <td align="left" valign="middle">
                                        <h6 class="fw-bold mb-1 font-sm text-dark">Jacob Jones</h6>
                                        <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                    </td>
                                    <td align="right" valign="top" class="text-muted font-sm">2 min ago</td>
                                </tr>
                            </table>
                            <p class="text-muted font-sm mb-0">Vivamus eget euismod magna. Nam sed lacinia nibh, et lacinia lacus.</p>
                        </div>
                        <div class="mb-4">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" class="mb-2">
                                <tr>
                                    <td width="55" align="left" valign="top"><img src="{{ asset('frontend/assets/avatar-ralph.png') }}" width="40" height="40" class="rounded-circle" alt="Ralph Edwards"></td>
                                    <td align="left" valign="middle">
                                        <h6 class="fw-bold mb-1 font-sm text-dark">Ralph Edwards</h6>
                                        <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                    </td>
                                    <td align="right" valign="top" class="text-muted font-sm">2 min ago</td>
                                </tr>
                            </table>
                            <p class="text-muted font-sm mb-4 lh-lg">200+ Canton Pak Choi Bok Choy Chinese Cabbage Seeds Heirloom Non-GMO Productive Brassica rapa VAR. chinensis, a.k.a. Canton's Choice, Bok Choi, from USA</p>
                            <button class="btn btn-light bg-success-light text-success rounded-pill fw-bold px-4 font-sm">Load More</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 pt-4 pt-lg-0" id="video-block">
                    <div class="position-relative mb-4">
                        <img src="{{ asset('frontend/assets/video-delivery.png') }}" class="img-fluid rounded w-100" alt="Video">
                        <button class="btn btn-success rounded-circle position-absolute top-50 start-50 translate-middle shadow-sm d-flex align-items-center justify-content-center border border-white border-2" style="width:47px; height:47px; padding-left: 15px; top: 12px;">
                            <i class="bi bi-play-fill text-white fs-3" style="bottom: 12px;"></i>
                        </button>
                    </div>
                    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border border-light-subtle rounded p-3 bg-white">
                        <tr>
                            <td width="50%" align="left" valign="middle" class="p-3">
                                <table border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="35" align="left" valign="top"><img src="{{ asset('frontend/assets/icon-discount.png') }}" width="24" alt="Discount"></td>
                                        <td align="left" valign="top">
                                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 13px;">64% Discount</h6>
                                            <p class="text-muted small mb-0 lh-1" style="font-size: 11px;">Save your 64% money</p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td width="50%" align="left" valign="middle" class="p-3">
                                <table border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="35" align="left" valign="top"><img src="{{ asset('frontend/assets/icon-organic-leaf.png') }}" width="24" alt="Organic"></td>
                                        <td align="left" valign="top">
                                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 13px;">100% Organic</h6>
                                            <p class="text-muted small mb-0 lh-1" style="font-size: 11px;">100% Organic Vegetables</p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- RELATED PRODUCTS -->
    <section class="related-products py-5 bg-white text-center border-top border-light-subtle">
        <div class="container">
            <h2 class="fw-bold mb-5">Related Products</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-0 border border-light-subtle rounded bg-white overflow-hidden text-start">
                
                <div class="col border-end border-light-subtle">
                    <div class="card product-card h-100 border-0 rounded-0 shadow-none position-relative" onclick="window.location.href='{{ route('frontend.product') }}'">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-2 py-1">Sale 50%</span>
                        <div class="p-4 text-center"><img src="{{ asset('frontend/assets/product-apple.png') }}" class="card-img-top w-75" alt="Green Apple"></div>
                        <div class="card-body d-flex justify-content-between align-items-end p-3 pt-0">
                            <div>
                                <p class="text-muted small mb-1">Green Apple</p>
                                <h6 class="fw-bold mb-1 text-dark">$14.99 <span class="text-muted text-decoration-line-through font-sm">$20.99</span></h6>
                                <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                            </div>
                            <button class="btn btn-light rounded-circle cart-btn-small border shadow-none" onclick="event.stopPropagation(); addToCart('p1', 'Green Apple', 14.99, 'assets/product-apple.png')"><img src="{{ asset('frontend/assets/Cart.png') }}" width="16" alt="Cart"></button>
                        </div>
                    </div>
                </div>

                <div class="col border-end border-light-subtle">
                    <div class="card product-card h-100 border-0 rounded-0 shadow-none" onclick="window.location.href='{{ route('frontend.product') }}'">
                        <div class="p-4 text-center"><img src="{{ asset('frontend/assets/cabbage-main.png') }}" class="card-img-top w-75" alt="Chanise Cabbage"></div>
                        <div class="card-body d-flex justify-content-between align-items-end p-3 pt-0">
                            <div>
                                <p class="text-muted small mb-1">Chanise Cabbage</p>
                                <h6 class="fw-bold mb-1 text-dark">$14.99</h6>
                                <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                            </div>
                            <button class="btn btn-light rounded-circle cart-btn-small border shadow-none" onclick="event.stopPropagation(); addToCart('p2', 'Chanise Cabbage', 14.99, 'assets/cabbage-main.png')"><img src="{{ asset('frontend/assets/Cart.png') }}" width="16" alt="Cart"></button>
                        </div>
                    </div>
                </div>

                <div class="col border-end border-light-subtle">
                    <div class="card product-card h-100 border-0 rounded-0 shadow-none position-relative" onclick="window.location.href='{{ route('frontend.product') }}'">
                        <div class="p-4 text-center bg-white"><img src="{{ asset('frontend/assets/product-capsicum.png') }}" class="card-img-top w-75" alt="Green Capsicum"></div>
                        <div class="card-body d-flex justify-content-between align-items-end p-3 pt-0 bg-white">
                            <div>
                                <p class="text-muted small mb-1">Green Capsicum</p>
                                <h6 class="fw-bold mb-1 text-dark">$14.99</h6>
                                <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                            </div>
                            <button class="btn btn-light rounded-circle cart-btn-small border shadow-none" onclick="event.stopPropagation(); addToCart('p3', 'Green Capsicum', 14.99, 'assets/product-capsicum.png')"><img src="{{ asset('frontend/assets/Cart.png') }}" width="16" alt="Cart"></button>
                        </div>
                    </div>
                </div>

                <div class="col border-light-subtle">
                    <div class="card product-card h-100 border-0 rounded-0 shadow-none" onclick="window.location.href='{{ route('frontend.product') }}'">
                        <div class="p-4 text-center"><img src="{{ asset('frontend/assets/product-ladies-finger.png') }}" class="card-img-top w-75" alt="Ladies Finger"></div>
                        <div class="card-body d-flex justify-content-between align-items-end p-3 pt-0">
                            <div>
                                <p class="text-muted small mb-1">Ladies Finger</p>
                                <h6 class="fw-bold mb-1 text-dark">$14.99</h6>
                                <div class="text-warning icon-sm"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i></div>
                            </div>
                            <button class="btn btn-light rounded-circle cart-btn-small border shadow-none" onclick="event.stopPropagation(); addToCart('p4', 'Ladies Finger', 14.99, 'assets/product-ladies-finger.png')"><img src="{{ asset('frontend/assets/Cart.png') }}" width="16" alt="Cart"></button>
                        </div>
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


    <!-- jQuery Library & Zoom Plugin -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-zoom/1.7.21/jquery.zoom.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/ecommerce_app.js') }}"></script> 
    <script src="{{ asset('frontend/product1_script.js') }}"></script>
@endsection

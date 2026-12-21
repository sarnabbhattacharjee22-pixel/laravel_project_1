@extends('frontend.layout')

@push('head')
<link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/index_responsive.css') }}">
<style>
    .eco-sr-wrap { max-width: 1200px; margin: 0 auto; padding: 32px 20px 64px; font-family: 'Poppins', system-ui, sans-serif; }
    .eco-sr-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb; margin-bottom: 28px; }
    .eco-sr-form { display: flex; flex: 1; max-width: 520px; border: 1.5px solid #cbd5e1; border-radius: 8px; overflow: hidden; background: #fff; }
    .eco-sr-form:focus-within { border-color: #00b207; box-shadow: 0 0 0 3px rgba(0,178,7,0.14); }
    .eco-sr-form input { flex: 1; border: none; padding: 11px 14px; font-size: 14px; outline: none; }
    .eco-sr-form button { background: #00b207; color: #fff; border: none; padding: 0 22px; font-weight: 600; cursor: pointer; }
    .eco-sr-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px; }
    .eco-sr-card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px; background: #fff; text-decoration: none; color: inherit; transition: border-color .2s, box-shadow .2s; display: flex; flex-direction: column; }
    .eco-sr-card:hover { border-color: #00b207; box-shadow: 0 8px 24px rgba(0,178,7,.10); }
    .eco-sr-card img { width: 100%; height: 170px; object-fit: contain; margin-bottom: 12px; }
    .eco-sr-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
    .eco-sr-pill { padding: 6px 14px; border-radius: 999px; border: 1px solid #d1d5db; background: #f9fafb; color: #1f2937; text-decoration: none; font-size: 13px; }
    .eco-sr-pill:hover { border-color: #00b207; color: #00b207; background: #f0fdf4; }
</style>
@endpush

@section('content')
<div class="eco-sr-wrap">
    <div class="eco-sr-top">
        <a href="{{ route('frontend.home') }}" style="display:flex;align-items:center;gap:8px;text-decoration:none;">
            <img src="{{ asset('frontend/assets/logo.png') }}" alt="Ecobazar" style="height:34px;">
        </a>
        <form action="{{ route('frontend.search') }}" method="GET" class="eco-sr-form">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search products, categories, or pages..." autofocus>
            <button type="submit">Search</button>
        </form>
        <a href="{{ route('frontend.shop') }}" style="color:#00b207;font-weight:600;text-decoration:none;">&larr; Back to Shop</a>
    </div>

    <h2 style="font-size:22px;font-weight:600;margin-bottom:6px;">
        @if($query !== '')
            Search results for &ldquo;{{ $query }}&rdquo;
        @else
            Browse All Products &amp; Categories
        @endif
    </h2>
    <p style="color:#6b7280;font-size:14px;margin-bottom:24px;">Found {{ count($results['products']) }} product(s) and {{ count($results['categories']) }} category match(es).</p>

    @if(count($results['categories']) > 0)
        <h4 style="font-size:14px;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin-bottom:10px;">Matching Categories</h4>
        <div class="eco-sr-pills">
            @foreach($results['categories'] as $cat)
                <a href="{{ $cat['url'] }}" class="eco-sr-pill">{{ $cat['name'] }}</a>
            @endforeach
        </div>
    @endif

    @if(count($results['products']) > 0)
        <h4 style="font-size:14px;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin-bottom:14px;">Products</h4>
        <div class="eco-sr-grid">
            @foreach($results['products'] as $prod)
                <a href="{{ $prod['url'] }}" class="eco-sr-card">
                    <img src="{{ $prod['image'] }}" alt="{{ $prod['title'] }}">
                    <div style="font-weight:600;font-size:15px;color:#111827;margin-bottom:6px;">{{ $prod['title'] }}</div>
                    <div style="margin-top:auto;display:flex;align-items:center;gap:8px;">
                        <span style="color:#00b207;font-weight:700;font-size:15px;">{{ $prod['price'] }}</span>
                        @if(!empty($prod['regular_price']))
                            <span style="color:#9ca3af;text-decoration:line-through;font-size:13px;">{{ $prod['regular_price'] }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div style="padding:48px 24px;text-align:center;border:1px dashed #d1d5db;border-radius:12px;">
            <p style="font-size:16px;color:#374151;margin-bottom:12px;">No products matched &ldquo;{{ $query }}&rdquo;.</p>
            <a href="{{ route('frontend.shop') }}" style="display:inline-block;background:#00b207;color:#fff;padding:10px 22px;border-radius:6px;text-decoration:none;font-weight:600;">Explore All Products</a>
        </div>
    @endif

    @if(count($results['pages']) > 0)
        <h4 style="font-size:14px;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin:32px 0 10px;">Quick Store Links</h4>
        <div class="eco-sr-pills">
            @foreach($results['pages'] as $pg)
                <a href="{{ $pg['url'] }}" class="eco-sr-pill">{{ $pg['title'] }}</a>
            @endforeach
        </div>
    @endif
</div>
@endsection

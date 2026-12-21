@props(['slug' => 'home'])
@php
    $global = \App\Models\SeoSetting::current();
    $cleanSlug = trim($slug, '/') ?: 'home';
    $meta = \App\Models\SeoMeta::where('slug', $cleanSlug)->first();

    $title = $meta ? $meta->resolvedTitle($global) : $global->site_name;
    $desc = $meta ? $meta->resolvedDescription($global) : $global->default_meta_description;
    $canonical = $meta?->canonical_url ?: url()->current();
    $robots = $meta ? $meta->robotsContent($global) : ($global->site_wide_indexing ? 'index, follow' : 'noindex, nofollow');

    // Pagination & Internal Search/Faceted Rules
    if ($global->noindex_internal_search && request()->has('q')) {
        $robots = 'noindex, follow';
    }
    if ($global->noindex_faceted_filters && count(array_intersect(array_keys(request()->query()), ['sort', 'filter', 'min_price', 'max_price', 'color', 'size'])) > 0) {
        $robots = 'noindex, follow';
    }
    if ($global->pagination_noindex_deep && (int) request()->query('page', 1) > 1) {
        $robots = 'noindex, follow';
        if ($global->pagination_canonical_rule === 'page_1') {
            $canonical = url()->current();
        }
    }

    $ogTitle = $meta?->og_title ?: $title;
    $ogDesc = $meta?->og_description ?: $desc;
    $ogImage = $meta?->og_image ?: $global->default_og_image;
    $ogImageAlt = $meta?->og_image_alt ?: $global->default_og_image_alt;
    $ogType = $meta?->og_type ?: 'website';
    $ogLocale = $meta?->og_locale ?: $global->default_og_locale;
    $verify = $global->verification_tags ?? [];
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $desc }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Verification Tags --}}
@if(!empty($verify['google']))<meta name="google-site-verification" content="{{ $verify['google'] }}">@endif
@if(!empty($verify['bing']))<meta name="msvalidate.01" content="{{ $verify['bing'] }}">@endif
@if(!empty($verify['yandex']))<meta name="yandex-verification" content="{{ $verify['yandex'] }}">@endif
@if(!empty($verify['baidu']))<meta name="baidu-site-verification" content="{{ $verify['baidu'] }}">@endif
@if(!empty($verify['pinterest']))<meta name="p:domain_verify" content="{{ $verify['pinterest'] }}">@endif

{{-- Open Graph --}}
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDesc }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $ogLocale }}">
@if($ogImage)<meta property="og:image" content="{{ url($ogImage) }}">@endif
@if($ogImageAlt)<meta property="og:image:alt" content="{{ $ogImageAlt }}">@endif

{{-- X / Twitter Card --}}
<meta name="twitter:card" content="{{ $meta?->twitter_card ?: 'summary_large_image' }}">
<meta name="twitter:title" content="{{ $meta?->twitter_title ?: $ogTitle }}">
<meta name="twitter:description" content="{{ $meta?->twitter_description ?: $ogDesc }}">
@if($meta?->twitter_image || $ogImage)<meta name="twitter:image" content="{{ url($meta?->twitter_image ?: $ogImage) }}">@endif
@if($meta?->twitter_site || $global->twitter_site)<meta name="twitter:site" content="{{ $meta?->twitter_site ?: $global->twitter_site }}">@endif
@if($meta?->twitter_creator || $global->twitter_creator)<meta name="twitter:creator" content="{{ $meta?->twitter_creator ?: $global->twitter_creator }}">@endif

{{-- Hreflang --}}
@foreach($meta?->hreflang_map ?? [] as $hl)
<link rel="alternate" hreflang="{{ $hl['locale'] }}" href="{{ $hl['url'] }}">
@endforeach
@if($meta?->x_default_locale)
<link rel="alternate" hreflang="x-default" href="{{ $meta->x_default_locale }}">
@endif

{{-- Global Organization & WebSite JSON-LD --}}
@php
    $orgData = $global->global_schema_data ?? [];
    $orgSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => $global->global_schema_type ?: 'Organization',
        'name' => $orgData['name'] ?? $global->site_name,
        'url' => url('/'),
        'logo' => !empty($orgData['logo']) ? url($orgData['logo']) : null,
        'telephone' => $orgData['phone'] ?? null,
        'email' => $orgData['email'] ?? null,
        'address' => $orgData['address'] ?? null,
        'openingHours' => $orgData['hours'] ?? null,
        'sameAs' => $orgData['sameAs'] ?? null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>

@if($global->website_schema_enabled)
@php
    $webSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $global->site_name,
        'url' => url('/'),
    ];
    if ($global->sitelinks_searchbox_enabled) {
        $webSchema['potentialAction'] = [
            '@type' => 'SearchAction',
            'target' => url($global->sitelinks_search_url ?: '/search?q={search_term_string}'),
            'query-input' => 'required name=search_term_string',
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($webSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endif

@if($meta?->custom_json_ld)
<script type="application/ld+json">{!! $meta->custom_json_ld !!}</script>
@endif

{{-- GA4 & GTM --}}
@if($global->ga4_measurement_id)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $global->ga4_measurement_id }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $global->ga4_measurement_id }}');</script>
@endif
@if($global->gtm_container_id)
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $global->gtm_container_id }}');</script>
@endif

{{-- Custom Head Scripts --}}
{!! $global->head_scripts !!}
{!! $meta?->head_scripts !!}

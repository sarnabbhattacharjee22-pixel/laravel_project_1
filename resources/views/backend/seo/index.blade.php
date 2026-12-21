@extends('backend.layout')

@section('backend_content')
<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">SEO &amp; Search Engine Management</h4>
            <p class="text-muted mb-0">Configure global indexing, per-page metadata, schema, sitemaps, redirects, and audits.</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-label-{{ $canEditTechnical ? 'primary' : 'info' }} px-3 py-2">
                <i class="bx bx-shield-quarter me-1"></i>
                Role: {{ ucwords(str_replace('_', ' ', auth()->user()->seo_role ?? 'technical_admin')) }}
            </span>
            <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-sitemap me-1"></i> View sitemap.xml
            </a>
            <a href="{{ route('admin.seo.export.json') }}" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-download me-1"></i> Export JSON
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Navigation Pills --}}
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-1" id="seoTabs" role="tablist">
        @php
            $tabs = [
                'global' => ['icon' => 'bx-globe', 'label' => 'Global & Technical'],
                'pages' => ['icon' => 'bx-file', 'label' => 'Page SEO & Previews'],
                'schema' => ['icon' => 'bx-code-curly', 'label' => 'Schema & JSON-LD'],
                'sitemap' => ['icon' => 'bx-sitemap', 'label' => 'Sitemap & robots.txt'],
                'redirects' => ['icon' => 'bx-transfer', 'label' => 'Redirects & 404s'],
                'audit' => ['icon' => 'bx-check-shield', 'label' => 'Bulk Editor, Audit & Media'],
                'integrations' => ['icon' => 'bx-plug', 'label' => 'Integrations, Scripts & Roles'],
            ];
        @endphp
        @foreach($tabs as $key => $t)
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === $key ? 'active' : '' }}"
                   data-bs-toggle="tab" href="#tab-{{ $key }}" role="tab">
                    <i class="bx {{ $t['icon'] }} me-1"></i> {{ $t['label'] }}
                </a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content p-0">
        {{-- TAB 1: GLOBAL & TECHNICAL SEO --}}
        <div class="tab-pane fade {{ $activeTab === 'global' ? 'show active' : '' }}" id="tab-global" role="tabpanel">
            <form action="{{ route('admin.seo.global.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header d-flex align-items-center">
                                <i class="bx bx-cog me-2 text-primary"></i>
                                <h5 class="mb-0">Title, Meta &amp; Social Defaults</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label">SITE NAME *</label>
                                        <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings->site_name) }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">TITLE SEPARATOR</label>
                                        <select name="title_separator" class="form-select">
                                            @foreach(['|', '-', '•', '—'] as $sep)
                                                <option value="{{ $sep }}" @selected($settings->title_separator === $sep)>{{ $sep }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">DEFAULT TITLE TEMPLATE</label>
                                        <input type="text" name="default_title_template" class="form-control" value="{{ old('default_title_template', $settings->default_title_template) }}">
                                        <small class="text-muted">Variables: <code>@{{page_title}}</code> <code>@{{separator}}</code> <code>@{{site_name}}</code></small>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">DEFAULT META DESCRIPTION</label>
                                        <textarea name="default_meta_description" rows="3" class="form-control">{{ old('default_meta_description', $settings->default_meta_description) }}</textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">DEFAULT OG LOCALE</label>
                                        <input type="text" name="default_og_locale" class="form-control" value="{{ old('default_og_locale', $settings->default_og_locale) }}" placeholder="en_US">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">X / TWITTER @SITE</label>
                                        <input type="text" name="twitter_site" class="form-control" value="{{ old('twitter_site', $settings->twitter_site) }}" placeholder="@yourstore">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">X / TWITTER @CREATOR</label>
                                        <input type="text" name="twitter_creator" class="form-control" value="{{ old('twitter_creator', $settings->twitter_creator) }}" placeholder="@founder">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header d-flex align-items-center">
                                <i class="bx bx-link-alt me-2 text-primary"></i>
                                <h5 class="mb-0">URL Normalization, Pagination &amp; Faceted Search Rules</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">TRAILING SLASH RULE</label>
                                        <select name="trailing_slash_rule" class="form-select">
                                            <option value="none" @selected($settings->trailing_slash_rule === 'none')>No Enforcement</option>
                                            <option value="strip_slash" @selected($settings->trailing_slash_rule === 'strip_slash')>Remove Trailing Slash</option>
                                            <option value="force_slash" @selected($settings->trailing_slash_rule === 'force_slash')>Force Trailing Slash (/)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">WWW VS. NON-WWW</label>
                                        <select name="www_rule" class="form-select">
                                            <option value="none" @selected($settings->www_rule === 'none')>No Enforcement</option>
                                            <option value="force_non_www" @selected($settings->www_rule === 'force_non_www')>Force Non-www</option>
                                            <option value="force_www" @selected($settings->www_rule === 'force_www')>Force www</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">PAGINATION CANONICAL</label>
                                        <select name="pagination_canonical_rule" class="form-select">
                                            <option value="self" @selected($settings->pagination_canonical_rule === 'self')>Self-Referencing (page=N)</option>
                                            <option value="page_1" @selected($settings->pagination_canonical_rule === 'page_1')>Canonical to Page 1</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="force_lowercase_urls" value="1" id="forceLower" @checked($settings->force_lowercase_urls)>
                                            <label class="form-check-label" for="forceLower">Force Lowercase URLs</label>
                                        </div>
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="force_https" value="1" id="forceHttps" @checked($settings->force_https)>
                                            <label class="form-check-label" for="forceHttps">Enforce HTTPS Redirect</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="pagination_noindex_deep" value="1" id="pagNoindex" @checked($settings->pagination_noindex_deep)>
                                            <label class="form-check-label" for="pagNoindex">Noindex Deep Paginated Pages (page &gt; 1)</label>
                                        </div>
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="noindex_internal_search" value="1" id="searchNoindex" @checked($settings->noindex_internal_search)>
                                            <label class="form-check-label" for="searchNoindex">Noindex Internal Search Results (?q=)</label>
                                        </div>
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="noindex_faceted_filters" value="1" id="facetNoindex" @checked($settings->noindex_faceted_filters)>
                                            <label class="form-check-label" for="facetNoindex">Noindex Faceted Filter URLs (?sort, ?color, ?price)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header d-flex align-items-center">
                                <i class="bx bx-image me-2 text-primary"></i>
                                <h5 class="mb-0">Default Social Share (OG) Image</h5>
                            </div>
                            <div class="card-body">
                                <div class="border rounded text-center p-3 mb-3 bg-light">
                                    @if($settings->default_og_image)
                                        <img src="{{ asset($settings->default_og_image) }}" class="img-fluid rounded" style="max-height: 150px;" alt="OG Preview">
                                    @else
                                        <i class="bx bx-cloud-upload bx-lg text-muted"></i>
                                        <p class="text-muted small mb-0">1200 &times; 630 px recommended</p>
                                    @endif
                                </div>
                                <input type="file" name="default_og_image" class="form-control mb-3" accept="image/*">
                                <label class="form-label">DEFAULT OG IMAGE ALT TEXT</label>
                                <input type="text" name="default_og_image_alt" class="form-control" value="{{ old('default_og_image_alt', $settings->default_og_image_alt) }}" placeholder="Brand banner description">
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header d-flex align-items-center">
                                <i class="bx bx-power-off me-2 text-danger"></i>
                                <h5 class="mb-0">Master Indexing &amp; Auto-Alt</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="site_wide_indexing" value="1" id="masterIndex" @checked($settings->site_wide_indexing)>
                                    <label class="form-check-label fw-semibold" for="masterIndex">
                                        Allow Search Engine Indexing
                                    </label>
                                    <small class="d-block text-muted">Turn OFF for staging/dev to force site-wide <code>noindex, nofollow</code>.</small>
                                </div>
                                <label class="form-label">AUTO-ALT FALLBACK RULE</label>
                                <select name="auto_alt_fallback_rule" class="form-select mb-3">
                                    <option value="filename" @selected($settings->auto_alt_fallback_rule === 'filename')>Cleaned Image Filename</option>
                                    <option value="page_title" @selected($settings->auto_alt_fallback_rule === 'page_title')>Current Page / Product Title</option>
                                    <option value="site_name" @selected($settings->auto_alt_fallback_rule === 'site_name')>Site Name Fallback</option>
                                    <option value="none" @selected($settings->auto_alt_fallback_rule === 'none')>Disabled</option>
                                </select>
                                <button type="submit" class="btn btn-primary w-100" @disabled(!$canEditMetadata)>
                                    <i class="bx bx-save me-1"></i> Save Global Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- TAB 2: PAGE-LEVEL SEO & LIVE PREVIEWS --}}
        <div class="tab-pane fade {{ $activeTab === 'pages' ? 'show active' : '' }}" id="tab-pages" role="tabpanel">
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <form method="GET" action="{{ route('admin.seo.index') }}" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="tab" value="pages">
                        <label class="fw-semibold text-nowrap mb-0">Select Page:</label>
                        <select name="page_id" class="form-select" style="min-width: 240px;" onchange="this.form.submit()">
                            @foreach($allPages as $p)
                                <option value="{{ $p->id }}" @selected($selectedPage?->id === $p->id)>
                                    {{ $p->page_name }} (/{{ $p->slug }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="resetPageFormForNew()">
                        <i class="bx bx-plus me-1"></i> Add New Page SEO Entry
                    </button>
                </div>
            </div>

            @php $p = $selectedPage; $r = $p?->robots_directives ?? []; @endphp
            <form id="pageSeoForm" action="{{ route('admin.seo.page.save') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="seo_page_id" value="{{ $p?->id }}">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bx bx-edit me-2 text-primary"></i>Per-Page Metadata &amp; Slug</h5>
                                <span class="badge bg-label-{{ $p?->meta_title ? 'success' : 'secondary' }}" id="titleInheritBadge">
                                    {{ $p?->meta_title ? 'Custom Override' : 'Inherited from Global' }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">PAGE NAME *</label>
                                        <input type="text" name="page_name" id="inp_page_name" class="form-control" value="{{ $p?->page_name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">FOCUS KEYWORD / TARGET TOPIC</label>
                                        <input type="text" name="focus_keyword" id="inp_focus_kw" class="form-control" value="{{ $p?->focus_keyword }}" placeholder="e.g. wireless headphones">
                                        <small id="kwCheckHint" class="text-muted"></small>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">URL SLUG *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">/</span>
                                            <input type="text" name="slug" id="inp_slug" class="form-control" value="{{ $p?->slug }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="auto_redirect_on_slug_change" value="1" id="auto301" @checked($p?->auto_redirect_on_slug_change ?? true)>
                                            <label class="form-check-label small" for="auto301">Auto-301 on Slug Change</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">META TITLE</label>
                                            <small id="titleCounter" class="text-muted">0 chars / 0px (max 580px)</small>
                                        </div>
                                        <input type="text" name="meta_title" id="inp_meta_title" class="form-control" value="{{ $p?->meta_title }}" placeholder="Leave blank to inherit global template">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">META DESCRIPTION</label>
                                            <small id="descCounter" class="text-muted">0 chars / 0px (max 920px)</small>
                                        </div>
                                        <textarea name="meta_description" id="inp_meta_desc" rows="3" class="form-control" placeholder="Leave blank to inherit global description">{{ $p?->meta_description }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">CANONICAL URL OVERRIDE</label>
                                        <input type="url" name="canonical_url" class="form-control" value="{{ $p?->canonical_url }}" placeholder="Defaults to self-referencing">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">BREADCRUMB TITLE OVERRIDE</label>
                                        <input type="text" name="breadcrumb_title" class="form-control" value="{{ $p?->breadcrumb_title }}" placeholder="Short breadcrumb label">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">INCOMING INTERNAL LINKS</label>
                                        <input type="number" min="0" name="incoming_links_count" class="form-control" value="{{ $p?->incoming_links_count ?? 0 }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">H1 TAG COUNT (HEADING VALIDATOR)</label>
                                        <input type="number" min="0" name="h1_count" class="form-control" value="{{ $p?->h1_count ?? 1 }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0"><i class="bx bx-bot me-2 text-primary"></i>Meta Robots, Sitemap &amp; lastmod</h5></div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">INDEXING</label>
                                        <select name="robots_index" class="form-select">
                                            <option value="index" @selected(($r['index'] ?? 'index') === 'index')>index</option>
                                            <option value="noindex" @selected(($r['index'] ?? '') === 'noindex')>noindex</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">LINK FOLLOWING</label>
                                        <select name="robots_follow" class="form-select">
                                            <option value="follow" @selected(($r['follow'] ?? 'follow') === 'follow')>follow</option>
                                            <option value="nofollow" @selected(($r['follow'] ?? '') === 'nofollow')>nofollow</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">MAX-IMAGE-PREVIEW</label>
                                        <select name="robots_max_image_preview" class="form-select">
                                            @foreach(['large', 'standard', 'none'] as $mip)
                                                <option value="{{ $mip }}" @selected(($r['max_image_preview'] ?? 'large') === $mip)>{{ $mip }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">MAX-SNIPPET (-1 = unlimited)</label>
                                        <input type="number" name="robots_max_snippet" class="form-control" value="{{ $r['max_snippet'] ?? '-1' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">MAX-VIDEO-PREVIEW (-1 = unlimited)</label>
                                        <input type="number" name="robots_max_video_preview" class="form-control" value="{{ $r['max_video_preview'] ?? '-1' }}">
                                    </div>
                                    <div class="col-12 d-flex flex-wrap gap-4 pt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="robots_noarchive" value="1" id="rNoarchive" @checked($r['noarchive'] ?? false)>
                                            <label class="form-check-label" for="rNoarchive">noarchive</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="robots_nosnippet" value="1" id="rNosnippet" @checked($r['nosnippet'] ?? false)>
                                            <label class="form-check-label" for="rNosnippet">nosnippet</label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="include_in_sitemap" value="1" id="incSitemap" @checked($p?->include_in_sitemap ?? true)>
                                            <label class="form-check-label" for="incSitemap">Include in Sitemap</label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="freeze_lastmod" value="1" id="freezeLastmod" @checked($p?->freeze_lastmod ?? false)>
                                            <label class="form-check-label" for="freezeLastmod">Freeze lastmod Timestamp</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0"><i class="bx bx-share-alt me-2 text-primary"></i>Open Graph &amp; X / Twitter Cards</h5></div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">OG:TITLE</label>
                                        <input type="text" name="og_title" id="inp_og_title" class="form-control" value="{{ $p?->og_title }}" placeholder="Inherits Meta Title">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">OG:TYPE</label>
                                        <select name="og_type" class="form-select">
                                            @foreach(['website', 'article', 'product', 'profile'] as $ot)
                                                <option value="{{ $ot }}" @selected(($p?->og_type ?? 'website') === $ot)>{{ $ot }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">OG:LOCALE</label>
                                        <input type="text" name="og_locale" class="form-control" value="{{ $p?->og_locale }}" placeholder="{{ $settings->default_og_locale }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">OG:DESCRIPTION</label>
                                        <textarea name="og_description" id="inp_og_desc" rows="2" class="form-control" placeholder="Inherits Meta Description">{{ $p?->og_description }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">OG:IMAGE UPLOAD</label>
                                        <input type="file" name="og_image_file" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">OG:IMAGE:ALT</label>
                                        <input type="text" name="og_image_alt" class="form-control" value="{{ $p?->og_image_alt }}">
                                    </div>
                                    <hr class="my-2">
                                    <div class="col-md-4">
                                        <label class="form-label">TWITTER:CARD</label>
                                        <select name="twitter_card" class="form-select">
                                            <option value="summary_large_image" @selected(($p?->twitter_card ?? '') === 'summary_large_image')>summary_large_image</option>
                                            <option value="summary" @selected(($p?->twitter_card ?? '') === 'summary')>summary</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">TWITTER:SITE</label>
                                        <input type="text" name="twitter_site" class="form-control" value="{{ $p?->twitter_site }}" placeholder="{{ $settings->twitter_site }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">TWITTER:CREATOR</label>
                                        <input type="text" name="twitter_creator" class="form-control" value="{{ $p?->twitter_creator }}" placeholder="{{ $settings->twitter_creator }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">TWITTER:TITLE</label>
                                        <input type="text" name="twitter_title" class="form-control" value="{{ $p?->twitter_title }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">TWITTER:DESCRIPTION</label>
                                        <input type="text" name="twitter_description" class="form-control" value="{{ $p?->twitter_description }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0"><i class="bx bx-code-alt me-2 text-primary"></i>Page Schema, Hreflang &amp; Custom Scripts</h5></div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">PAGE SCHEMA TYPE</label>
                                        <select name="schema_type" class="form-select">
                                            @foreach(['WebPage','Article','BlogPosting','Product','FAQPage','HowTo','BreadcrumbList','Event','JobPosting','Course','Recipe'] as $st)
                                                <option value="{{ $st }}" @selected(($p?->schema_type ?? 'WebPage') === $st)>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">HREFLANG X-DEFAULT URL</label>
                                        <input type="url" name="x_default_locale" class="form-control" value="{{ $p?->x_default_locale }}" placeholder="https://example.com/">
                                    </div>

                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label mb-0">FAQPAGE SCHEMA REPEATER</label>
                                            <button type="button" class="btn btn-xs btn-outline-primary" onclick="addFaqRow()">+ Add FAQ</button>
                                        </div>
                                        <div id="faqContainer">
                                            @foreach($p?->schema_data['faqs'] ?? [] as $faq)
                                                <div class="row g-2 mb-2 faq-row">
                                                    <div class="col-md-5"><input type="text" name="faq_q[]" class="form-control form-control-sm" value="{{ $faq['question'] }}" placeholder="Question"></div>
                                                    <div class="col-md-6"><input type="text" name="faq_a[]" class="form-control form-control-sm" value="{{ $faq['answer'] }}" placeholder="Answer"></div>
                                                    <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.faq-row').remove()">&times;</button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label mb-0">INTERNATIONAL SEO (HREFLANG LOCALE MAPPING)</label>
                                            <button type="button" class="btn btn-xs btn-outline-primary" onclick="addHreflangRow()">+ Add Locale</button>
                                        </div>
                                        <div id="hreflangContainer">
                                            @foreach($p?->hreflang_map ?? [] as $hl)
                                                <div class="row g-2 mb-2 hl-row">
                                                    <div class="col-md-3"><input type="text" name="hreflang_locale[]" class="form-control form-control-sm" value="{{ $hl['locale'] }}" placeholder="en-US / bn-BD"></div>
                                                    <div class="col-md-8"><input type="url" name="hreflang_url[]" class="form-control form-control-sm" value="{{ $hl['url'] }}" placeholder="https://example.com/bn/"></div>
                                                    <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.hl-row').remove()">&times;</button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">CUSTOM RAW JSON-LD OVERRIDE</label>
                                            <small id="jsonLdStatus" class="text-muted">JSON syntax validator ready</small>
                                        </div>
                                        <textarea name="custom_json_ld" id="inp_json_ld" rows="4" class="form-control font-monospace" placeholder='{"@@context":"https://schema.org","@type":"Product"}'>{{ $p?->custom_json_ld }}</textarea>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">
                                            PER-PAGE CODE INJECTION
                                            @if(!$canEditTechnical)<span class="badge bg-label-warning ms-1">Locked to Technical Admin</span>@endif
                                        </label>
                                        <textarea name="head_scripts" rows="2" class="form-control font-monospace mb-2" placeholder="Custom <head> scripts" @disabled(!$canEditTechnical)>{{ $p?->head_scripts }}</textarea>
                                        <textarea name="body_open_scripts" rows="2" class="form-control font-monospace mb-2" placeholder="Custom after-<body> scripts" @disabled(!$canEditTechnical)>{{ $p?->body_open_scripts }}</textarea>
                                        <textarea name="body_close_scripts" rows="2" class="form-control font-monospace" placeholder="Custom before-</body> scripts" @disabled(!$canEditTechnical)>{{ $p?->body_close_scripts }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-4" @disabled(!$canEditMetadata)>
                            <i class="bx bx-save me-1"></i> Save Page SEO Settings
                        </button>
                    </div>

                    <div class="col-lg-5">
                        <div class="sticky-top" style="top: 85px;">
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="bx bxl-google me-1 text-primary"></i> Live Google SERP Preview</h6>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary active" onclick="setSerpMode('desktop', this)">Desktop</button>
                                        <button type="button" class="btn btn-outline-primary" onclick="setSerpMode('mobile', this)">Mobile</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="serpPreviewBox" class="p-3 border rounded bg-white">
                                        <div class="small text-muted mb-1" id="serpUrl">{{ url('/') }}/<span id="serpSlug">{{ $p?->slug }}</span></div>
                                        <div class="fs-5 fw-normal mb-1" style="color: #1a0dab; line-height: 1.3;" id="serpTitle">{{ $p?->resolvedTitle($settings) }}</div>
                                        <div class="small" style="color: #4d5156;" id="serpDesc">{{ $p?->resolvedDescription($settings) }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="bx bx-share me-1 text-info"></i> Live Social Share Preview</h6>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary active" onclick="setSocialMode('Facebook', this)">FB</button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="setSocialMode('X / Twitter', this)">X</button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="setSocialMode('WhatsApp', this)">WA</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="border rounded overflow-hidden bg-light">
                                        <div class="bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 150px;">
                                            @php $previewImg = $p?->og_image ?: $settings->default_og_image; @endphp
                                            @if($previewImg)
                                                <img src="{{ asset($previewImg) }}" class="w-100 h-100 object-fit-cover" alt="Social Preview">
                                            @else
                                                <span class="text-muted small"><i class="bx bx-image me-1"></i>OG Image Preview (1200&times;630)</span>
                                            @endif
                                        </div>
                                        <div class="p-3 bg-white">
                                            <div class="text-uppercase text-muted" style="font-size: 11px;"><span id="socialNetLabel">Facebook</span> &bull; {{ request()->getHost() }}</div>
                                            <div class="fw-semibold text-dark mt-1" id="socialTitle">{{ $p?->og_title ?: $p?->resolvedTitle($settings) }}</div>
                                            <div class="small text-muted text-truncate" id="socialDesc">{{ $p?->og_description ?: $p?->resolvedDescription($settings) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- TAB 3: GLOBAL SCHEMA & STRUCTURED DATA --}}
        <div class="tab-pane fade {{ $activeTab === 'schema' ? 'show active' : '' }}" id="tab-schema" role="tabpanel">
            @php $gs = $settings->global_schema_data ?? []; @endphp
            <form action="{{ route('admin.seo.schema.update') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header"><h5 class="mb-0">Global Organization / LocalBusiness / Person Schema</h5></div>
                            <div class="card-body row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">ENTITY TYPE</label>
                                    <select name="global_schema_type" class="form-select">
                                        @foreach(['Organization', 'LocalBusiness', 'Person'] as $gt)
                                            <option value="{{ $gt }}" @selected($settings->global_schema_type === $gt)>{{ $gt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">ENTITY NAME</label>
                                    <input type="text" name="schema_name" class="form-control" value="{{ $gs['name'] ?? $settings->site_name }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">LOGO URL</label>
                                    <input type="text" name="schema_logo" class="form-control" value="{{ $gs['logo'] ?? '' }}" placeholder="/assets/img/logo.png">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">CONTACT PHONE</label>
                                    <input type="text" name="schema_phone" class="form-control" value="{{ $gs['phone'] ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">CONTACT EMAIL</label>
                                    <input type="email" name="schema_email" class="form-control" value="{{ $gs['email'] ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">OPENING HOURS</label>
                                    <input type="text" name="schema_hours" class="form-control" value="{{ $gs['hours'] ?? 'Mo-Fr 09:00-18:00' }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">STREET ADDRESS</label>
                                    <input type="text" name="schema_address" class="form-control" value="{{ $gs['address'] ?? '' }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">SAMEAS SOCIAL LINKS (one URL per line)</label>
                                    <textarea name="schema_same_as" rows="3" class="form-control" placeholder="https://facebook.com/yourpage&#10;https://instagram.com/yourpage">{{ implode("\n", $gs['sameAs'] ?? []) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">WebSite &amp; Sitelinks Search Box</h5></div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="website_schema_enabled" value="1" id="wsSchema" @checked($settings->website_schema_enabled)>
                                    <label class="form-check-label" for="wsSchema">Enable WebSite JSON-LD Schema</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="sitelinks_searchbox_enabled" value="1" id="slBox" @checked($settings->sitelinks_searchbox_enabled)>
                                    <label class="form-check-label" for="slBox">Enable Google Sitelinks Search Box</label>
                                </div>
                                <label class="form-label">SEARCH TARGET URL PATTERN</label>
                                <input type="text" name="sitelinks_search_url" class="form-control mb-3" value="{{ $settings->sitelinks_search_url }}">
                                <button type="submit" class="btn btn-primary w-100" @disabled(!$canEditMetadata)>
                                    <i class="bx bx-save me-1"></i> Save Global Schema
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- TAB 4: XML SITEMAP & ROBOTS.TXT --}}
        <div class="tab-pane fade {{ $activeTab === 'sitemap' ? 'show active' : '' }}" id="tab-sitemap" role="tabpanel">
            @php $sm = $settings->sitemap_config ?? []; @endphp
            <div class="row g-4">
                <div class="col-lg-6">
                    <form action="{{ route('admin.seo.sitemap.update') }}" method="POST">
                        @csrf
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">XML Sitemap Manager</h5>
                                <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-xs btn-outline-primary">/sitemap.xml</a>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="sitemap_enabled" value="1" id="smEn" @checked($sm['enabled'] ?? true)>
                                    <label class="form-check-label fw-semibold" for="smEn">Enable Dynamic XML Sitemap</label>
                                </div>
                                <div class="d-flex flex-wrap gap-3 mb-3">
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="include_pages" value="1" @checked($sm['include_pages'] ?? true)> <label class="form-check-label">SEO Pages</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="include_products" value="1" @checked($sm['include_products'] ?? true)> <label class="form-check-label">Products</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="include_categories" value="1" @checked($sm['include_categories'] ?? true)> <label class="form-check-label">Categories</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="include_lastmod" value="1" @checked($sm['include_lastmod'] ?? true)> <label class="form-check-label">Include &lt;lastmod&gt;</label></div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">MAX URLS PER SITEMAP (SPLIT LIMIT)</label>
                                    <input type="number" name="split_limit" class="form-control" value="{{ $sm['split_limit'] ?? 5000 }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">EXCLUDE IDS / URL PATTERNS (comma-separated)</label>
                                    <input type="text" name="exclude_patterns" class="form-control" value="{{ $sm['exclude_patterns'] ?? '/admin/*,/cart,/checkout' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">CUSTOM EXTRA URLS (one per line)</label>
                                    <textarea name="custom_urls" rows="3" class="form-control">{{ $sm['custom_urls'] ?? '' }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100" @disabled(!$canEditTechnical)>
                                    <i class="bx bx-refresh me-1"></i> Save &amp; Regenerate Sitemap
                                </button>
                                @if(!empty($sm['last_generated_at']))
                                    <small class="d-block text-muted text-center mt-2">Last regenerated: {{ $sm['last_generated_at'] }}</small>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">robots.txt Editor</h5>
                            <form action="{{ route('admin.seo.robots.reset') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-xs btn-outline-warning" @disabled(!$canEditTechnical)>Reset to Default</button>
                            </form>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info py-2 small">
                                <i class="bx bx-lock-alt me-1"></i> <strong>Hardcoded Protection:</strong> <code>Disallow: /admin</code> is automatically enforced on save.
                            </div>
                            <form action="{{ route('admin.seo.robots.update') }}" method="POST">
                                @csrf
                                <textarea name="robots_txt" rows="11" class="form-control font-monospace mb-3" @disabled(!$canEditTechnical)>{{ $settings->robots_txt }}</textarea>
                                <button type="submit" class="btn btn-primary w-100" @disabled(!$canEditTechnical)>
                                    <i class="bx bx-save me-1"></i> Save robots.txt
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 5: REDIRECT MANAGER & 404 MONITOR --}}
        <div class="tab-pane fade {{ $activeTab === 'redirects' ? 'show active' : '' }}" id="tab-redirects" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="mb-0">Redirect Manager (301 / 302 / 307 / 308 / 410 / 451)</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.seo.redirects.export') }}" class="btn btn-sm btn-outline-secondary">Export CSV</a>
                        <form action="{{ route('admin.seo.redirects.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-1">
                            @csrf
                            <input type="file" name="csv_file" class="form-control form-control-sm" accept=".csv" required>
                            <button type="submit" class="btn btn-sm btn-outline-primary" @disabled(!$canEditTechnical)>Import CSV</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.seo.redirects.store') }}" method="POST" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-4"><input type="text" name="source_path" class="form-control" placeholder="Source path (e.g. /old-product)" required></div>
                        <div class="col-md-4"><input type="text" name="destination_url" class="form-control" placeholder="Destination URL (blank for 410/451)"></div>
                        <div class="col-md-2">
                            <select name="status_code" class="form-select">
                                @foreach([301, 302, 307, 308, 410, 451] as $code)
                                    <option value="{{ $code }}">{{ $code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-center gap-2">
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="is_regex" value="1" id="rxChk"><label class="form-check-label small" for="rxChk">Regex</label></div>
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1" @disabled(!$canEditTechnical)>Add</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Source</th><th>Destination</th><th>Code</th><th>Hits</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                @forelse($redirects as $rd)
                                    <tr>
                                        <td><code>{{ $rd->source_path }}</code> @if($rd->is_regex)<span class="badge bg-label-info">REGEX</span>@endif</td>
                                        <td>{{ $rd->destination_url ?: '—' }}</td>
                                        <td><span class="badge bg-label-primary">{{ $rd->status_code }}</span></td>
                                        <td>{{ $rd->hits }}</td>
                                        <td><span class="badge bg-label-{{ $rd->is_active ? 'success' : 'secondary' }}">{{ $rd->is_active ? 'Active' : 'Paused' }}</span></td>
                                        <td class="d-flex gap-1">
                                            <form action="{{ route('admin.seo.redirects.toggle', $rd) }}" method="POST">@csrf<button class="btn btn-xs btn-outline-secondary">Toggle</button></form>
                                            <form action="{{ route('admin.seo.redirects.delete', $rd) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-xs btn-outline-danger">Delete</button></form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">No redirects configured yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">404 Error Monitor</h5>
                    <form action="{{ route('admin.seo.404.clear') }}" method="POST">@csrf<button class="btn btn-xs btn-outline-danger" @disabled(!$canEditTechnical)>Clear Logs</button></form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>URL</th><th>Hits</th><th>Referrer</th><th>Last Seen</th><th>One-Click Redirect</th></tr></thead>
                        <tbody>
                            @forelse($logs404 as $log)
                                <tr>
                                    <td><code>{{ $log->url }}</code></td>
                                    <td><span class="badge bg-label-danger">{{ $log->hits }}</span></td>
                                    <td class="small text-muted">{{ $log->referrer ?: 'Direct' }}</td>
                                    <td class="small">{{ $log->last_seen_at?->diffForHumans() }}</td>
                                    <td>
                                        @if($log->is_resolved)
                                            <span class="badge bg-label-success">Redirected</span>
                                        @else
                                            <form action="{{ route('admin.seo.404.redirect', $log) }}" method="POST" class="d-flex gap-1">
                                                @csrf
                                                <input type="text" name="destination_url" class="form-control form-control-sm" placeholder="/new-url" required>
                                                <button class="btn btn-xs btn-primary text-nowrap" @disabled(!$canEditTechnical)>Create Redirect</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">No 404 errors logged.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 6: BULK EDITOR, SEO AUDIT & IMAGE ALT MANAGER --}}
        <div class="tab-pane fade {{ $activeTab === 'audit' ? 'show active' : '' }}" id="tab-audit" role="tabpanel">
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                    <span class="fw-semibold me-2">SEO Audit Filter:</span>
                    @php
                        $filters = [
                            'all' => "All ({$auditStats['total_pages']})",
                            'missing_desc' => "Missing Desc ({$auditStats['missing_desc']})",
                            'duplicate_titles' => "Duplicate Titles ({$auditStats['duplicate_titles']})",
                            'long_titles' => "Long Titles >60 ({$auditStats['long_titles']})",
                            'noindex' => "Noindex ({$auditStats['noindex']})",
                            'missing_og' => "Missing OG Img ({$auditStats['missing_og']})",
                            'orphan' => "Orphan Pages 0 Links ({$auditStats['orphan']})",
                            'heading_issues' => "H1 Issues ({$auditStats['heading_issues']})",
                        ];
                    @endphp
                    @foreach($filters as $fk => $flabel)
                        <a href="{{ route('admin.seo.index', ['tab' => 'audit', 'audit_filter' => $fk]) }}"
                           class="btn btn-sm {{ $auditFilter === $fk ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $flabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('admin.seo.bulk.update') }}" method="POST">
                @csrf
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Bulk SEO Table Editor</h5>
                        <button type="submit" class="btn btn-primary btn-sm" @disabled(!$canEditMetadata)>Save All Inline Changes</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Page</th>
                                    <th>Meta Title</th>
                                    <th>Meta Description</th>
                                    <th>Slug</th>
                                    <th>Links / H1</th>
                                    <th>Noindex</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($filteredPages as $fp)
                                    <tr>
                                        <td class="fw-semibold">{{ $fp->page_name }}</td>
                                        <td><input type="text" name="bulk[{{ $fp->id }}][meta_title]" class="form-control form-control-sm" value="{{ $fp->meta_title }}"></td>
                                        <td><input type="text" name="bulk[{{ $fp->id }}][meta_description]" class="form-control form-control-sm" value="{{ $fp->meta_description }}"></td>
                                        <td><input type="text" name="bulk[{{ $fp->id }}][slug]" class="form-control form-control-sm" value="{{ $fp->slug }}"></td>
                                        <td class="small">
                                            <span class="badge bg-label-{{ $fp->incoming_links_count === 0 ? 'warning' : 'info' }}">{{ $fp->incoming_links_count }} links</span>
                                            <span class="badge bg-label-{{ $fp->heading_status === 'valid' ? 'success' : 'danger' }}">H1: {{ $fp->h1_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" name="bulk[{{ $fp->id }}][noindex]" value="1" @checked(($fp->robots_directives['index'] ?? 'index') === 'noindex')>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-3">No pages match this audit filter.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="card-header"><h5 class="mb-0">Image Alt Text Manager</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.seo.image_alt.save') }}" method="POST" class="row g-2 mb-3">
                        @csrf
                        <div class="col-md-4"><input type="text" name="image_path" class="form-control" placeholder="/storage/products/item.jpg" required></div>
                        <div class="col-md-4"><input type="text" name="alt_text" class="form-control" placeholder="Descriptive alt text"></div>
                        <div class="col-md-3"><input type="text" name="context_label" class="form-control" placeholder="Product / Banner"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100" @disabled(!$canEditMetadata)>Save</button></div>
                    </form>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Image Path</th><th>Alt Text</th><th>Context</th></tr></thead>
                        <tbody>
                            @forelse($imageAlts as $ia)
                                <tr><td><code>{{ $ia->image_path }}</code></td><td>{{ $ia->alt_text }}</td><td>{{ $ia->context_label }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-muted text-center">No custom image alt overrides yet. Auto-alt fallback is set to: <strong>{{ $settings->auto_alt_fallback_rule }}</strong>.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 7: INTEGRATIONS, SCRIPTS, IMPORT/EXPORT & ROLES --}}
        <div class="tab-pane fade {{ $activeTab === 'integrations' ? 'show active' : '' }}" id="tab-integrations" role="tabpanel">
            @php $vt = $settings->verification_tags ?? []; @endphp
            <div class="row g-4">
                <div class="col-lg-7">
                    <form action="{{ route('admin.seo.integrations.update') }}" method="POST">
                        @csrf
                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">Search Engine Verification &amp; Analytics</h5></div>
                            <div class="card-body row g-3">
                                <div class="col-md-6"><label class="form-label">GOOGLE SEARCH CONSOLE</label><input type="text" name="verify_google" class="form-control" value="{{ $vt['google'] ?? '' }}"></div>
                                <div class="col-md-6"><label class="form-label">BING WEBMASTER</label><input type="text" name="verify_bing" class="form-control" value="{{ $vt['bing'] ?? '' }}"></div>
                                <div class="col-md-4"><label class="form-label">YANDEX</label><input type="text" name="verify_yandex" class="form-control" value="{{ $vt['yandex'] ?? '' }}"></div>
                                <div class="col-md-4"><label class="form-label">BAIDU</label><input type="text" name="verify_baidu" class="form-control" value="{{ $vt['baidu'] ?? '' }}"></div>
                                <div class="col-md-4"><label class="form-label">PINTEREST</label><input type="text" name="verify_pinterest" class="form-control" value="{{ $vt['pinterest'] ?? '' }}"></div>
                                <hr class="my-2">
                                <div class="col-md-6"><label class="form-label">GA4 MEASUREMENT ID</label><input type="text" name="ga4_measurement_id" class="form-control" value="{{ $settings->ga4_measurement_id }}" placeholder="G-XXXXXXXXXX"></div>
                                <div class="col-md-6"><label class="form-label">GTM CONTAINER ID</label><input type="text" name="gtm_container_id" class="form-control" value="{{ $settings->gtm_container_id }}" placeholder="GTM-XXXXXXX"></div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">Global Code Injection Boxes</h5></div>
                            <div class="card-body">
                                <label class="form-label">CUSTOM &lt;HEAD&gt; CODE</label>
                                <textarea name="head_scripts" rows="3" class="form-control font-monospace mb-3" @disabled(!$canEditTechnical)>{{ $settings->head_scripts }}</textarea>
                                <label class="form-label">AFTER &lt;BODY&gt; OPEN CODE</label>
                                <textarea name="body_open_scripts" rows="2" class="form-control font-monospace mb-3" @disabled(!$canEditTechnical)>{{ $settings->body_open_scripts }}</textarea>
                                <label class="form-label">BEFORE &lt;/BODY&gt; CLOSE CODE</label>
                                <textarea name="body_close_scripts" rows="2" class="form-control font-monospace mb-3" @disabled(!$canEditTechnical)>{{ $settings->body_close_scripts }}</textarea>
                                <button type="submit" class="btn btn-primary w-100" @disabled(!$canEditTechnical)>
                                    <i class="bx bx-save me-1"></i> Save Integrations &amp; Global Scripts
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="card mb-4">
                        <div class="card-header"><h5 class="mb-0">Search Console &amp; Analytics Snapshot</h5></div>
                        <div class="card-body">
                            <div class="row text-center g-2">
                                <div class="col-4"><div class="p-2 border rounded"><div class="small text-muted">Indexed Pages</div><div class="fs-5 fw-bold text-primary">{{ $auditStats['total_pages'] - $auditStats['noindex'] }}</div></div></div>
                                <div class="col-4"><div class="p-2 border rounded"><div class="small text-muted">Active Redirects</div><div class="fs-5 fw-bold text-info">{{ $redirects->where('is_active', true)->count() }}</div></div></div>
                                <div class="col-4"><div class="p-2 border rounded"><div class="small text-muted">Open 404s</div><div class="fs-5 fw-bold text-danger">{{ $logs404->where('is_resolved', false)->count() }}</div></div></div>
                            </div>
                            <small class="d-block text-muted mt-3">
                                Status: {{ $settings->ga4_measurement_id ? "GA4 Connected ({$settings->ga4_measurement_id})" : 'Enter GA4 / GTM ID to activate tracking.' }}
                            </small>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header"><h5 class="mb-0">Full SEO JSON Backup &amp; Restore</h5></div>
                        <div class="card-body">
                            <a href="{{ route('admin.seo.export.json') }}" class="btn btn-outline-primary w-100 mb-3">
                                <i class="bx bx-download me-1"></i> Export Full SEO JSON
                            </a>
                            <form action="{{ route('admin.seo.import.json') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="json_file" class="form-control mb-2" accept=".json" required>
                                <button type="submit" class="btn btn-outline-secondary w-100" @disabled(!$canEditTechnical)>
                                    <i class="bx bx-upload me-1"></i> Import SEO JSON Backup
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><h5 class="mb-0">Role-Based SEO Permissions</h5></div>
                        <div class="card-body">
                            <form action="{{ route('admin.seo.permissions.update') }}" method="POST">
                                @csrf
                                @foreach($users as $u)
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <div class="fw-semibold small">{{ $u->name }}</div>
                                            <div class="text-muted" style="font-size: 11px;">{{ $u->email }}</div>
                                        </div>
                                        <select name="roles[{{ $u->id }}]" class="form-select form-select-sm" style="width: 165px;" @disabled(!$canEditTechnical)>
                                            <option value="technical_admin" @selected(($u->seo_role ?? 'technical_admin') === 'technical_admin')>Technical Admin</option>
                                            <option value="metadata_editor" @selected(($u->seo_role ?? '') === 'metadata_editor')>Metadata Editor</option>
                                            <option value="viewer" @selected(($u->seo_role ?? '') === 'viewer')>Read-Only Viewer</option>
                                        </select>
                                    </div>
                                @endforeach
                                <button type="submit" class="btn btn-primary btn-sm w-100 mt-2" @disabled(!$canEditTechnical)>Save Role Permissions</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const globalSite = @json($settings->site_name);
    const globalSep = @json($settings->title_separator);
    const globalTpl = @json($settings->default_title_template);
    const globalDesc = @json($settings->default_meta_description ?? '');

    const elTitle = document.getElementById('inp_meta_title');
    const elDesc = document.getElementById('inp_meta_desc');
    const elSlug = document.getElementById('inp_slug');
    const elPageName = document.getElementById('inp_page_name');
    const elKw = document.getElementById('inp_focus_kw');
    const elOgTitle = document.getElementById('inp_og_title');
    const elOgDesc = document.getElementById('inp_og_desc');
    const elJsonLd = document.getElementById('inp_json_ld');

    function measurePx(text, font) {
        const c = measurePx.c || (measurePx.c = document.createElement('canvas'));
        const ctx = c.getContext('2d');
        ctx.font = font;
        return Math.round(ctx.measureText(text).width);
    }

    function updatePreviews() {
        if (!elTitle) return;
        const pageName = elPageName.value.trim() || 'Page';
        const rawTitle = elTitle.value.trim();
        const resolvedTitle = rawTitle || globalTpl
            .replace('{' + '{page_title}' + '}', pageName)
            .replace('{' + '{separator}' + '}', globalSep)
            .replace('{' + '{site_name}' + '}', globalSite);
        const rawDesc = elDesc.value.trim();
        const resolvedDesc = rawDesc || globalDesc;

        const tPx = measurePx(resolvedTitle, '20px Arial');
        const dPx = measurePx(resolvedDesc, '14px Arial');
        const tCnt = document.getElementById('titleCounter');
        const dCnt = document.getElementById('descCounter');
        tCnt.textContent = `${resolvedTitle.length} chars / ${tPx}px (max 580px)`;
        tCnt.className = tPx > 580 ? 'text-danger fw-semibold' : 'text-muted';
        dCnt.textContent = `${resolvedDesc.length} chars / ${dPx}px (max 920px)`;
        dCnt.className = dPx > 920 ? 'text-danger fw-semibold' : 'text-muted';

        const badge = document.getElementById('titleInheritBadge');
        badge.textContent = rawTitle ? 'Custom Override' : 'Inherited from Global';
        badge.className = rawTitle ? 'badge bg-label-success' : 'badge bg-label-secondary';

        const kw = (elKw.value || '').trim().toLowerCase();
        const kwHint = document.getElementById('kwCheckHint');
        if (kw) {
            const inT = resolvedTitle.toLowerCase().includes(kw);
            const inD = resolvedDesc.toLowerCase().includes(kw);
            const inS = (elSlug.value || '').toLowerCase().includes(kw.replace(/\s+/g, '-'));
            kwHint.innerHTML = `Title: ${inT ? '✅' : '❌'} | Desc: ${inD ? '✅' : '❌'} | Slug: ${inS ? '✅' : '❌'}`;
        } else {
            kwHint.textContent = '';
        }

        document.getElementById('serpSlug').textContent = elSlug.value.trim();
        document.getElementById('serpTitle').textContent = resolvedTitle;
        document.getElementById('serpDesc').textContent = resolvedDesc;
        document.getElementById('socialTitle').textContent = elOgTitle.value.trim() || resolvedTitle;
        document.getElementById('socialDesc').textContent = elOgDesc.value.trim() || resolvedDesc;
    }

    [elTitle, elDesc, elSlug, elPageName, elKw, elOgTitle, elOgDesc].forEach(el => {
        if (el) el.addEventListener('input', updatePreviews);
    });

    if (elJsonLd) {
        elJsonLd.addEventListener('input', () => {
            const st = document.getElementById('jsonLdStatus');
            if (!elJsonLd.value.trim()) { st.textContent = 'Empty (auto schema active)'; st.className = 'text-muted'; return; }
            try {
                JSON.parse(elJsonLd.value);
                st.textContent = '✅ Valid JSON-LD';
                st.className = 'text-success fw-semibold';
            } catch (e) {
                st.textContent = '❌ ' + e.message;
                st.className = 'text-danger fw-semibold';
            }
        });
    }

    window.setSerpMode = function(mode, btn) {
        btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('serpPreviewBox').style.maxWidth = mode === 'mobile' ? '360px' : '100%';
    };

    window.setSocialMode = function(net, btn) {
        btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('socialNetLabel').textContent = net;
    };

    window.addFaqRow = function() {
        document.getElementById('faqContainer').insertAdjacentHTML('beforeend',
            `<div class="row g-2 mb-2 faq-row">
                <div class="col-md-5"><input type="text" name="faq_q[]" class="form-control form-control-sm" placeholder="Question"></div>
                <div class="col-md-6"><input type="text" name="faq_a[]" class="form-control form-control-sm" placeholder="Answer"></div>
                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.faq-row').remove()">&times;</button></div>
            </div>`
        );
    };

    window.addHreflangRow = function() {
        document.getElementById('hreflangContainer').insertAdjacentHTML('beforeend',
            `<div class="row g-2 mb-2 hl-row">
                <div class="col-md-3"><input type="text" name="hreflang_locale[]" class="form-control form-control-sm" placeholder="en-US"></div>
                <div class="col-md-8"><input type="url" name="hreflang_url[]" class="form-control form-control-sm" placeholder="https://example.com/"></div>
                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.hl-row').remove()">&times;</button></div>
            </div>`
        );
    };

    window.resetPageFormForNew = function() {
        document.getElementById('seo_page_id').value = '';
        document.getElementById('pageSeoForm').reset();
        document.getElementById('inp_page_name').value = '';
        document.getElementById('inp_slug').value = '';
        document.getElementById('inp_meta_title').value = '';
        document.getElementById('inp_meta_desc').value = '';
        document.getElementById('inp_page_name').focus();
        updatePreviews();
    };

    updatePreviews();
})();
</script>
@endsection
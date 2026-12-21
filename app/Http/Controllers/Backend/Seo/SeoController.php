<?php

namespace App\Http\Controllers\Backend\Seo;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seo404Log;
use App\Models\SeoImageAlt;
use App\Models\SeoMeta;
use App\Models\SeoRedirect;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    protected function userSeoRole(): string
    {
        return auth()->user()->seo_role ?? 'technical_admin';
    }

    protected function canEditTechnical(): bool
    {
        return $this->userSeoRole() === 'technical_admin';
    }

    protected function canEditMetadata(): bool
    {
        return in_array($this->userSeoRole(), ['technical_admin', 'metadata_editor']);
    }

    public function index(Request $request)
    {
        $settings = SeoSetting::current();

        // Seed a default Home page SEO entry if empty so the UI is immediately interactive
        if (SeoMeta::count() === 0) {
            SeoMeta::create([
                'page_name' => 'Home Page',
                'slug' => 'home',
                'meta_title' => null,
                'meta_description' => null,
                'schema_type' => 'WebPage',
                'robots_directives' => [
                    'index' => 'index',
                    'follow' => 'follow',
                    'noarchive' => false,
                    'nosnippet' => false,
                    'max_snippet' => '-1',
                    'max_image_preview' => 'large',
                    'max_video_preview' => '-1',
                ],
                'incoming_links_count' => 12,
                'h1_count' => 1,
                'heading_status' => 'valid',
            ]);
        }

        // Audit filtering
        $auditFilter = $request->get('audit_filter', 'all');
        $pagesQuery = SeoMeta::query()->orderBy('id');

        $allPages = SeoMeta::all();
        $duplicateTitles = $allPages->whereNotNull('meta_title')
            ->groupBy('meta_title')
            ->filter(fn ($group) => $group->count() > 1)
            ->keys()
            ->toArray();

        $filteredPages = match ($auditFilter) {
            'missing_desc' => $pagesQuery->where(fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', ''))->get(),
            'duplicate_titles' => $pagesQuery->whereIn('meta_title', $duplicateTitles)->get(),
            'long_titles' => $pagesQuery->whereRaw('LENGTH(meta_title) > 60')->get(),
            'noindex' => $pagesQuery->get()->filter(fn ($p) => ($p->robots_directives['index'] ?? 'index') === 'noindex')->values(),
            'missing_og' => $pagesQuery->where(fn ($q) => $q->whereNull('og_image')->orWhere('og_image', ''))->get(),
            'orphan' => $pagesQuery->where('incoming_links_count', 0)->get(),
            'heading_issues' => $pagesQuery->where('heading_status', '!=', 'valid')->get(),
            default => $pagesQuery->get(),
        };

        $selectedPage = $request->filled('page_id')
            ? SeoMeta::find($request->get('page_id')) ?? $allPages->first()
            : $allPages->first();

        $redirects = SeoRedirect::latest()->get();
        $logs404 = Seo404Log::orderByDesc('hits')->get();
        $imageAlts = SeoImageAlt::latest()->get();
        $users = User::select('id', 'name', 'email', 'seo_role')->get();

        // Audit Summary Counts
        $auditStats = [
            'total_pages' => $allPages->count(),
            'missing_desc' => $allPages->filter(fn ($p) => empty($p->meta_description))->count(),
            'duplicate_titles' => count($duplicateTitles),
            'long_titles' => $allPages->filter(fn ($p) => strlen((string) $p->meta_title) > 60)->count(),
            'noindex' => $allPages->filter(fn ($p) => ($p->robots_directives['index'] ?? 'index') === 'noindex')->count(),
            'missing_og' => $allPages->filter(fn ($p) => empty($p->og_image))->count(),
            'orphan' => $allPages->where('incoming_links_count', 0)->count(),
            'heading_issues' => $allPages->where('heading_status', '!=', 'valid')->count(),
        ];

        $canEditTechnical = $this->canEditTechnical();
        $canEditMetadata = $this->canEditMetadata();
        $activeTab = $request->get('tab', 'global');

        return view('backend.seo.index', compact(
            'settings',
            'allPages',
            'filteredPages',
            'selectedPage',
            'redirects',
            'logs404',
            'imageAlts',
            'users',
            'auditStats',
            'auditFilter',
            'canEditTechnical',
            'canEditMetadata',
            'activeTab'
        ));
    }

    public function updateGlobal(Request $request)
    {
        abort_unless($this->canEditMetadata(), 403, 'Insufficient SEO permissions.');

        $settings = SeoSetting::current();

        $data = $request->validate([
            'site_name' => 'required|string|max:120',
            'title_separator' => ['required', \Illuminate\Validation\Rule::in(['|', '-', '•', '—'])],
            'default_title_template' => 'required|string|max:200',
            'default_meta_description' => 'nullable|string|max:320',
            'default_og_image' => 'nullable|image|max:4096',
            'default_og_image_alt' => 'nullable|string|max:200',
            'trailing_slash_rule' => 'required|in:none,force_slash,strip_slash',
            'www_rule' => 'required|in:none,force_www,force_non_www',
            'pagination_canonical_rule' => 'required|in:self,page_1',
            'twitter_site' => 'nullable|string|max:100',
            'twitter_creator' => 'nullable|string|max:100',
            'default_og_locale' => 'nullable|string|max:20',
            'auto_alt_fallback_rule' => 'nullable|in:none,filename,page_title,site_name',
        ]);

        if ($request->hasFile('default_og_image')) {
            $path = $request->file('default_og_image')->store('seo/og', 'public');
            $data['default_og_image'] = '/storage/' . $path;
        } else {
            unset($data['default_og_image']);
        }

        // Boolean toggles
        $data['site_wide_indexing'] = $request->boolean('site_wide_indexing');
        $data['force_lowercase_urls'] = $request->boolean('force_lowercase_urls');
        $data['force_https'] = $request->boolean('force_https');
        $data['pagination_noindex_deep'] = $request->boolean('pagination_noindex_deep');
        $data['noindex_internal_search'] = $request->boolean('noindex_internal_search');
        $data['noindex_faceted_filters'] = $request->boolean('noindex_faceted_filters');

        $settings->update($data);
        SeoSetting::flushCache();

        return redirect()->route('admin.seo.index', ['tab' => 'global'])
            ->with('success', 'Global & Technical SEO settings updated successfully.');
    }

    public function savePageMeta(Request $request)
    {
        abort_unless($this->canEditMetadata(), 403, 'Insufficient SEO permissions.');

        $id = $request->input('id');
        $existing = $id ? SeoMeta::find($id) : null;

        $request->validate([
            'page_name' => 'required|string|max:150',
            'slug' => [
                'required',
                'string',
                'max:200',
                'regex:/^[a-z0-9\-\/]+$/',
                'unique:seo_metas,slug,' . ($existing?->id ?? 'NULL'),
            ],
            'focus_keyword' => 'nullable|string|max:120',
            'meta_title' => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:320',
            'canonical_url' => 'nullable|url|max:255',
            'breadcrumb_title' => 'nullable|string|max:120',
            'og_image_file' => 'nullable|image|max:4096',
            'custom_json_ld' => 'nullable|string',
        ], [
            'slug.regex' => 'Slug may only contain lowercase letters, numbers, hyphens, and slashes.',
        ]);

        // Validate JSON-LD syntax if provided
        if ($request->filled('custom_json_ld')) {
            json_decode($request->input('custom_json_ld'));
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['custom_json_ld' => 'Invalid JSON-LD syntax: ' . json_last_error_msg()])->withInput();
            }
        }

        // Auto-301 redirect if slug changed
        $newSlug = trim($request->input('slug'), '/');
        if ($existing && $existing->slug !== $newSlug && $request->boolean('auto_redirect_on_slug_change')) {
            SeoRedirect::firstOrCreate(
                ['source_path' => '/' . ltrim($existing->slug, '/')],
                [
                    'destination_url' => '/' . ltrim($newSlug, '/'),
                    'status_code' => 301,
                    'is_active' => true,
                    'is_regex' => false,
                ]
            );
        }

        $ogImage = $request->input('og_image', $existing?->og_image);
        if ($request->hasFile('og_image_file')) {
            $ogImage = '/storage/' . $request->file('og_image_file')->store('seo/og', 'public');
        }

        // Parse FAQ repeater rows
        $faqQuestions = $request->input('faq_q', []);
        $faqAnswers = $request->input('faq_a', []);
        $faqs = [];
        foreach ($faqQuestions as $i => $q) {
            if (!empty(trim((string) $q))) {
                $faqs[] = ['question' => trim($q), 'answer' => trim((string) ($faqAnswers[$i] ?? ''))];
            }
        }

        // Parse hreflang rows
        $hrefLangs = $request->input('hreflang_locale', []);
        $hrefUrls = $request->input('hreflang_url', []);
        $hrefMap = [];
        foreach ($hrefLangs as $i => $loc) {
            if (!empty(trim((string) $loc)) && !empty(trim((string) ($hrefUrls[$i] ?? '')))) {
                $hrefMap[] = ['locale' => trim($loc), 'url' => trim($hrefUrls[$i])];
            }
        }

        $payload = [
            'page_name' => $request->input('page_name'),
            'slug' => $newSlug,
            'auto_redirect_on_slug_change' => $request->boolean('auto_redirect_on_slug_change'),
            'focus_keyword' => $request->input('focus_keyword'),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'canonical_url' => $request->input('canonical_url'),
            'breadcrumb_title' => $request->input('breadcrumb_title'),
            'include_in_sitemap' => $request->boolean('include_in_sitemap'),
            'freeze_lastmod' => $request->boolean('freeze_lastmod'),
            'robots_directives' => [
                'index' => $request->input('robots_index', 'index'),
                'follow' => $request->input('robots_follow', 'follow'),
                'noarchive' => $request->boolean('robots_noarchive'),
                'nosnippet' => $request->boolean('robots_nosnippet'),
                'max_snippet' => $request->input('robots_max_snippet', '-1'),
                'max_image_preview' => $request->input('robots_max_image_preview', 'large'),
                'max_video_preview' => $request->input('robots_max_video_preview', '-1'),
            ],
            'og_title' => $request->input('og_title'),
            'og_description' => $request->input('og_description'),
            'og_image' => $ogImage,
            'og_image_alt' => $request->input('og_image_alt'),
            'og_type' => $request->input('og_type', 'website'),
            'og_locale' => $request->input('og_locale'),
            'twitter_card' => $request->input('twitter_card', 'summary_large_image'),
            'twitter_title' => $request->input('twitter_title'),
            'twitter_description' => $request->input('twitter_description'),
            'twitter_image' => $request->input('twitter_image'),
            'twitter_site' => $request->input('twitter_site'),
            'twitter_creator' => $request->input('twitter_creator'),
            'schema_type' => $request->input('schema_type', 'WebPage'),
            'schema_data' => [
                'faqs' => $faqs,
                'headline' => $request->input('schema_headline'),
                'price' => $request->input('schema_price'),
                'currency' => $request->input('schema_currency', 'USD'),
            ],
            'custom_json_ld' => $request->input('custom_json_ld'),
            'x_default_locale' => $request->input('x_default_locale'),
            'hreflang_map' => $hrefMap,
            'incoming_links_count' => (int) $request->input('incoming_links_count', $existing?->incoming_links_count ?? 0),
            'h1_count' => (int) $request->input('h1_count', $existing?->h1_count ?? 1),
        ];

        $h1 = $payload['h1_count'];
        $payload['heading_status'] = $h1 === 1 ? 'valid' : ($h1 === 0 ? 'missing_h1' : 'multiple_h1');

        if (!$payload['freeze_lastmod']) {
            $payload['custom_lastmod_at'] = now();
        }

        if ($this->canEditTechnical()) {
            $payload['head_scripts'] = $request->input('head_scripts');
            $payload['body_open_scripts'] = $request->input('body_open_scripts');
            $payload['body_close_scripts'] = $request->input('body_close_scripts');
        }

        $meta = $existing ? tap($existing)->update($payload) : SeoMeta::create($payload);

        return redirect()->route('admin.seo.index', ['tab' => 'pages', 'page_id' => $meta->id])
            ->with('success', "SEO metadata saved for \"{$meta->page_name}\".");
    }

    public function deletePageMeta(SeoMeta $seoMeta)
    {
        abort_unless($this->canEditTechnical(), 403);
        $seoMeta->delete();
        return redirect()->route('admin.seo.index', ['tab' => 'pages'])->with('success', 'SEO page entry deleted.');
    }

    public function updateSchema(Request $request)
    {
        abort_unless($this->canEditMetadata(), 403);
        $settings = SeoSetting::current();

        $sameAs = array_values(array_filter(array_map('trim', explode("\n", (string) $request->input('schema_same_as')))));

        $settings->update([
            'global_schema_type' => $request->input('global_schema_type', 'Organization'),
            'global_schema_data' => [
                'name' => $request->input('schema_name'),
                'logo' => $request->input('schema_logo'),
                'phone' => $request->input('schema_phone'),
                'email' => $request->input('schema_email'),
                'address' => $request->input('schema_address'),
                'hours' => $request->input('schema_hours'),
                'sameAs' => $sameAs,
            ],
            'website_schema_enabled' => $request->boolean('website_schema_enabled'),
            'sitelinks_searchbox_enabled' => $request->boolean('sitelinks_searchbox_enabled'),
            'sitelinks_search_url' => $request->input('sitelinks_search_url', '/search?q={search_term_string}'),
        ]);
        SeoSetting::flushCache();

        return redirect()->route('admin.seo.index', ['tab' => 'schema'])
            ->with('success', 'Global Schema & Structured Data updated.');
    }

    public function updateSitemap(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403, 'Only Technical SEO Admins can edit Sitemap settings.');
        $settings = SeoSetting::current();

        $settings->update([
            'sitemap_config' => [
                'enabled' => $request->boolean('sitemap_enabled'),
                'include_products' => $request->boolean('include_products'),
                'include_categories' => $request->boolean('include_categories'),
                'include_pages' => $request->boolean('include_pages'),
                'split_limit' => max(100, (int) $request->input('split_limit', 5000)),
                'include_lastmod' => $request->boolean('include_lastmod'),
                'custom_urls' => $request->input('custom_urls', ''),
                'exclude_patterns' => $request->input('exclude_patterns', ''),
                'last_generated_at' => now()->toDateTimeString(),
            ],
        ]);
        SeoSetting::flushCache();

        return redirect()->route('admin.seo.index', ['tab' => 'sitemap'])
            ->with('success', 'XML Sitemap configuration updated & regenerated.');
    }

    public function publicSitemap()
    {
        $settings = SeoSetting::current();
        $cfg = $settings->sitemap_config ?? [];
        if (empty($cfg['enabled'])) {
            abort(404);
        }

        $excludes = array_filter(array_map('trim', explode(',', (string) ($cfg['exclude_patterns'] ?? ''))));
        $urls = [];

        if (!empty($cfg['include_pages'])) {
            foreach (SeoMeta::where('include_in_sitemap', true)->get() as $page) {
                if (($page->robots_directives['index'] ?? 'index') === 'noindex') continue;
                $loc = url('/' . ltrim($page->slug === 'home' ? '' : $page->slug, '/'));
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => ($page->custom_lastmod_at ?? $page->updated_at)?->toAtomString(),
                ];
            }
        }

        if (!empty($cfg['include_products']) && class_exists(Product::class)) {
            foreach (Product::all() as $prod) {
                $slug = $prod->slug ?? $prod->id;
                $urls[] = ['loc' => url("/product/{$slug}"), 'lastmod' => $prod->updated_at?->toAtomString()];
            }
        }

        if (!empty($cfg['include_categories']) && class_exists(Category::class)) {
            foreach (Category::all() as $cat) {
                $slug = $cat->slug ?? $cat->id;
                $urls[] = ['loc' => url("/category/{$slug}"), 'lastmod' => $cat->updated_at?->toAtomString()];
            }
        }

        foreach (array_filter(array_map('trim', explode("\n", (string) ($cfg['custom_urls'] ?? '')))) as $custom) {
            $urls[] = ['loc' => Str::startsWith($custom, 'http') ? $custom : url($custom), 'lastmod' => now()->toAtomString()];
        }

        // Apply exclude patterns & split limit
        $urls = array_filter($urls, function ($item) use ($excludes) {
            foreach ($excludes as $pat) {
                if (Str::is('*' . ltrim($pat, '/') . '*', $item['loc'])) {
                    return false;
                }
            }
            return true;
        });
        $urls = array_slice($urls, 0, (int) ($cfg['split_limit'] ?? 5000));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            if (!empty($cfg['include_lastmod']) && !empty($u['lastmod'])) {
                $xml .= '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function updateRobots(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403, 'Only Technical SEO Admins can edit robots.txt.');
        $content = (string) $request->input('robots_txt', '');

        // Hardcoded /admin protection
        if (!preg_match('/Disallow:\s*\/admin/i', $content)) {
            $content = rtrim($content) . "\n\n# Enforced Admin Protection\nUser-agent: *\nDisallow: /admin\nDisallow: /admin/\n";
        }

        $settings = SeoSetting::current();
        $settings->update(['robots_txt' => $content]);
        SeoSetting::flushCache();

        File::put(public_path('robots.txt'), $content);

        return redirect()->route('admin.seo.index', ['tab' => 'sitemap'])
            ->with('success', 'robots.txt updated with enforced /admin protection.');
    }

    public function resetRobots()
    {
        abort_unless($this->canEditTechnical(), 403);
        $default = SeoSetting::defaultRobotsTxt();
        SeoSetting::current()->update(['robots_txt' => $default]);
        SeoSetting::flushCache();
        File::put(public_path('robots.txt'), $default);

        return redirect()->route('admin.seo.index', ['tab' => 'sitemap'])
            ->with('success', 'robots.txt reset to default.');
    }

    public function publicRobots()
    {
        $content = SeoSetting::current()->robots_txt ?: SeoSetting::defaultRobotsTxt();
        return response($content, 200)->header('Content-Type', 'text/plain');
    }

    public function storeRedirect(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403);
        $data = $request->validate([
            'source_path' => 'required|string|max:255',
            'destination_url' => 'nullable|string|max:255',
            'status_code' => 'required|in:301,302,307,308,410,451',
        ]);
        $data['is_regex'] = $request->boolean('is_regex');
        $data['is_active'] = true;

        SeoRedirect::create($data);

        return redirect()->route('admin.seo.index', ['tab' => 'redirects'])
            ->with('success', 'Redirect rule created.');
    }

    public function toggleRedirect(SeoRedirect $redirect)
    {
        abort_unless($this->canEditTechnical(), 403);
        $redirect->update(['is_active' => !$redirect->is_active]);
        return redirect()->route('admin.seo.index', ['tab' => 'redirects'])->with('success', 'Redirect status toggled.');
    }

    public function deleteRedirect(SeoRedirect $redirect)
    {
        abort_unless($this->canEditTechnical(), 403);
        $redirect->delete();
        return redirect()->route('admin.seo.index', ['tab' => 'redirects'])->with('success', 'Redirect deleted.');
    }

    public function exportRedirectsCsv()
    {
        $rows = SeoRedirect::all();
        $csv = "source_path,is_regex,destination_url,status_code,hits,is_active\n";
        foreach ($rows as $r) {
            $csv .= sprintf(
                '"%s",%d,"%s",%d,%d,%d' . "\n",
                str_replace('"', '""', $r->source_path),
                $r->is_regex ? 1 : 0,
                str_replace('"', '""', (string) $r->destination_url),
                $r->status_code,
                $r->hits,
                $r->is_active ? 1 : 0
            );
        }
        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="seo-redirects.csv"',
        ]);
    }

    public function importRedirectsCsv(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403);
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt']);
        $lines = file($request->file('csv_file')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $count = 0;
        foreach (array_slice($lines, 1) as $line) {
            $cols = str_getcsv($line);
            if (count($cols) >= 4 && !empty($cols[0])) {
                SeoRedirect::updateOrCreate(
                    ['source_path' => $cols[0]],
                    [
                        'is_regex' => (bool) ($cols[1] ?? false),
                        'destination_url' => $cols[2] ?? '/',
                        'status_code' => in_array((int) $cols[3], [301, 302, 307, 308, 410, 451]) ? (int) $cols[3] : 301,
                        'is_active' => (bool) ($cols[5] ?? true),
                    ]
                );
                $count++;
            }
        }
        return redirect()->route('admin.seo.index', ['tab' => 'redirects'])
            ->with('success', "Imported {$count} redirects from CSV.");
    }

    public function createRedirectFrom404(Request $request, Seo404Log $log)
    {
        abort_unless($this->canEditTechnical(), 403);
        $request->validate(['destination_url' => 'required|string|max:255']);
        SeoRedirect::updateOrCreate(
            ['source_path' => $log->url],
            ['destination_url' => $request->input('destination_url'), 'status_code' => 301, 'is_active' => true]
        );
        $log->update(['is_resolved' => true]);

        return redirect()->route('admin.seo.index', ['tab' => 'redirects'])
            ->with('success', "301 Redirect created for 404 URL: {$log->url}");
    }

    public function clear404Logs()
    {
        abort_unless($this->canEditTechnical(), 403);
        Seo404Log::truncate();
        return redirect()->route('admin.seo.index', ['tab' => 'redirects'])->with('success', '404 logs cleared.');
    }

    public function bulkUpdateMeta(Request $request)
    {
        abort_unless($this->canEditMetadata(), 403);
        $items = $request->input('bulk', []);
        foreach ($items as $id => $row) {
            $meta = SeoMeta::find($id);
            if (!$meta) continue;
            $robots = $meta->robots_directives ?? ['index' => 'index', 'follow' => 'follow'];
            $robots['index'] = !empty($row['noindex']) ? 'noindex' : 'index';
            $meta->update([
                'meta_title' => $row['meta_title'] ?? $meta->meta_title,
                'meta_description' => $row['meta_description'] ?? $meta->meta_description,
                'slug' => Str::slug($row['slug'] ?? $meta->slug, '-'),
                'robots_directives' => $robots,
            ]);
        }
        return redirect()->route('admin.seo.index', ['tab' => 'audit'])
            ->with('success', 'Bulk SEO changes saved.');
    }

    public function saveImageAlt(Request $request)
    {
        abort_unless($this->canEditMetadata(), 403);
        $request->validate([
            'image_path' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'context_label' => 'nullable|string|max:120',
        ]);
        SeoImageAlt::updateOrCreate(
            ['image_path' => $request->input('image_path')],
            ['alt_text' => $request->input('alt_text'), 'context_label' => $request->input('context_label')]
        );
        return redirect()->route('admin.seo.index', ['tab' => 'audit'])->with('success', 'Image alt text saved.');
    }

    public function updateIntegrations(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403, 'Only Technical SEO Admins can edit Scripts & Integrations.');
        $settings = SeoSetting::current();
        $settings->update([
            'verification_tags' => [
                'google' => $request->input('verify_google'),
                'bing' => $request->input('verify_bing'),
                'yandex' => $request->input('verify_yandex'),
                'baidu' => $request->input('verify_baidu'),
                'pinterest' => $request->input('verify_pinterest'),
            ],
            'ga4_measurement_id' => $request->input('ga4_measurement_id'),
            'gtm_container_id' => $request->input('gtm_container_id'),
            'head_scripts' => $request->input('head_scripts'),
            'body_open_scripts' => $request->input('body_open_scripts'),
            'body_close_scripts' => $request->input('body_close_scripts'),
        ]);
        SeoSetting::flushCache();

        return redirect()->route('admin.seo.index', ['tab' => 'integrations'])
            ->with('success', 'Verification tags, Analytics & Code Injection saved.');
    }

    public function updatePermissions(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403);
        foreach ($request->input('roles', []) as $userId => $role) {
            if (in_array($role, ['technical_admin', 'metadata_editor', 'viewer'])) {
                User::where('id', $userId)->update(['seo_role' => $role]);
            }
        }
        return redirect()->route('admin.seo.index', ['tab' => 'integrations'])
            ->with('success', 'Role-based SEO permissions updated.');
    }

    public function exportAllJson()
    {
        $bundle = [
            'exported_at' => now()->toIso8601String(),
            'settings' => SeoSetting::current()->toArray(),
            'pages' => SeoMeta::all()->toArray(),
            'redirects' => SeoRedirect::all()->toArray(),
            'image_alts' => SeoImageAlt::all()->toArray(),
        ];

        return response()->json($bundle, 200, [
            'Content-Disposition' => 'attachment; filename="seo-full-backup-' . now()->format('Y-m-d') . '.json"',
        ], JSON_PRETTY_PRINT);
    }

    public function importAllJson(Request $request)
    {
        abort_unless($this->canEditTechnical(), 403);
        $request->validate(['json_file' => 'required|file|mimes:json,txt']);
        $data = json_decode(file_get_contents($request->file('json_file')->getRealPath()), true);
        if (!is_array($data)) {
            return back()->withErrors(['json_file' => 'Invalid JSON backup file.']);
        }

        if (!empty($data['settings'])) {
            $s = $data['settings'];
            unset($s['id'], $s['created_at'], $s['updated_at']);
            SeoSetting::current()->update($s);
            SeoSetting::flushCache();
        }
        foreach ($data['pages'] ?? [] as $p) {
            unset($p['id'], $p['created_at'], $p['updated_at']);
            if (!empty($p['slug'])) {
                SeoMeta::updateOrCreate(['slug' => $p['slug']], $p);
            }
        }
        foreach ($data['redirects'] ?? [] as $r) {
            unset($r['id'], $r['created_at'], $r['updated_at']);
            if (!empty($r['source_path'])) {
                SeoRedirect::updateOrCreate(['source_path' => $r['source_path']], $r);
            }
        }

        return redirect()->route('admin.seo.index', ['tab' => 'integrations'])
            ->with('success', 'Full SEO settings & metadata imported successfully.');
    }
}

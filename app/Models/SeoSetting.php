<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    protected $guarded = ['id'];

    protected static ?self $cachedInstance = null;

    protected $casts = [
        'site_wide_indexing' => 'boolean',
        'force_lowercase_urls' => 'boolean',
        'force_https' => 'boolean',
        'pagination_noindex_deep' => 'boolean',
        'noindex_internal_search' => 'boolean',
        'noindex_faceted_filters' => 'boolean',
        'website_schema_enabled' => 'boolean',
        'sitelinks_searchbox_enabled' => 'boolean',
        'global_schema_data' => 'array',
        'sitemap_config' => 'array',
        'verification_tags' => 'array',
    ];

    public static function defaultRobotsTxt(): string
    {
        $sitemapUrl = url('/sitemap.xml');
        return "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/\nDisallow: /login\nDisallow: /register\n\nSitemap: {$sitemapUrl}\n";
    }

    public static function current(): self
    {
        if (self::$cachedInstance instanceof self) {
            return self::$cachedInstance;
        }

        return self::$cachedInstance = self::firstOrCreate([], [
            'site_name' => config('app.name', 'My Store'),
            'title_separator' => '|',
            'default_title_template' => '{{page_title}} {{separator}} {{site_name}}',
            'default_meta_description' => 'Shop the best products online with fast delivery and great deals.',
            'site_wide_indexing' => true,
            'global_schema_type' => 'Organization',
            'global_schema_data' => [
                'name' => config('app.name', 'My Store'),
                'logo' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
                'hours' => 'Mo-Fr 09:00-18:00',
                'sameAs' => [],
            ],
            'sitemap_config' => [
                'enabled' => true,
                'include_products' => true,
                'include_categories' => true,
                'include_pages' => true,
                'split_limit' => 5000,
                'include_lastmod' => true,
                'custom_urls' => '',
                'exclude_patterns' => '/admin/*,/cart,/checkout',
            ],
            'robots_txt' => self::defaultRobotsTxt(),
            'verification_tags' => [
                'google' => '',
                'bing' => '',
                'yandex' => '',
                'baidu' => '',
                'pinterest' => '',
            ],
        ]);
    }

    public static function flushCache(): void
    {
        self::$cachedInstance = null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'auto_redirect_on_slug_change' => 'boolean',
        'include_in_sitemap' => 'boolean',
        'freeze_lastmod' => 'boolean',
        'custom_lastmod_at' => 'datetime',
        'robots_directives' => 'array',
        'schema_data' => 'array',
        'hreflang_map' => 'array',
    ];

    public function seoable()
    {
        return $this->morphTo();
    }

    public function resolvedTitle(?SeoSetting $global = null): string
    {
        $global = $global ?? SeoSetting::current();
        if (!empty($this->meta_title)) {
            return $this->meta_title;
        }
        return str_replace(
            ['{{page_title}}', '{{separator}}', '{{site_name}}'],
            [$this->page_name, $global->title_separator, $global->site_name],
            $global->default_title_template
        );
    }

    public function resolvedDescription(?SeoSetting $global = null): string
    {
        $global = $global ?? SeoSetting::current();
        return !empty($this->meta_description) ? $this->meta_description : (string) $global->default_meta_description;
    }

    public function robotsContent(?SeoSetting $global = null): string
    {
        $global = $global ?? SeoSetting::current();
        if (!$global->site_wide_indexing) {
            return 'noindex, nofollow';
        }
        $r = $this->robots_directives ?? [];
        $parts = [
            ($r['index'] ?? 'index'),
            ($r['follow'] ?? 'follow'),
        ];
        if (!empty($r['noarchive'])) $parts[] = 'noarchive';
        if (!empty($r['nosnippet'])) $parts[] = 'nosnippet';
        if (isset($r['max_snippet']) && $r['max_snippet'] !== '') $parts[] = 'max-snippet:' . $r['max_snippet'];
        if (!empty($r['max_image_preview'])) $parts[] = 'max-image-preview:' . $r['max_image_preview'];
        if (isset($r['max_video_preview']) && $r['max_video_preview'] !== '') $parts[] = 'max-video-preview:' . $r['max_video_preview'];
        return implode(', ', $parts);
    }
}

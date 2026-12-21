<?php

namespace App\Http\Middleware;

use App\Models\Seo404Log;
use App\Models\SeoRedirect;
use App\Models\SeoSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class SeoMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin*') || $request->is('api*') || !Schema::hasTable('seo_redirects')) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/');

        // 1. Check Active Redirects
        $redirects = SeoRedirect::where('is_active', true)->get();
        foreach ($redirects as $redirect) {
            $matched = $redirect->is_regex
                ? @preg_match('#' . $redirect->source_path . '#', $path) === 1
                : rtrim($redirect->source_path, '/') === rtrim($path, '/');

            if ($matched) {
                $redirect->increment('hits');
                if (in_array($redirect->status_code, [410, 451])) {
                    abort($redirect->status_code);
                }
                return redirect()->to($redirect->destination_url ?: '/', $redirect->status_code);
            }
        }

        // 2. URL Normalization (HTTPS, www, lowercase, trailing slash)
        if ($request->isMethod('GET') && app()->environment('production')) {
            $settings = SeoSetting::current();
            $scheme = $settings->force_https ? 'https' : $request->getScheme();
            $host = $request->getHost();
            if ($settings->www_rule === 'force_www' && !str_starts_with($host, 'www.')) {
                $host = 'www.' . $host;
            } elseif ($settings->www_rule === 'force_non_www' && str_starts_with($host, 'www.')) {
                $host = substr($host, 4);
            }
            $uri = $request->getRequestUri();
            $pathPart = parse_url($uri, PHP_URL_PATH) ?? '/';
            $queryPart = parse_url($uri, PHP_URL_QUERY);
            if ($settings->force_lowercase_urls) {
                $pathPart = strtolower($pathPart);
            }
            if ($settings->trailing_slash_rule === 'strip_slash' && $pathPart !== '/') {
                $pathPart = rtrim($pathPart, '/');
            } elseif ($settings->trailing_slash_rule === 'force_slash' && !str_ends_with($pathPart, '/')) {
                $pathPart .= '/';
            }
            $target = $scheme . '://' . $host . $pathPart . ($queryPart ? '?' . $queryPart : '');
            if ($target !== $request->fullUrl()) {
                return redirect()->to($target, 301);
            }
        }

        $response = $next($request);

        // 3. Log 404 Errors
        if ($response->getStatusCode() === 404 && Schema::hasTable('seo_404_logs')) {
            $log = Seo404Log::firstOrNew(['url' => $path]);
            $log->referrer = $request->headers->get('referer');
            $log->hits = $log->exists ? $log->hits + 1 : 1;
            $log->last_seen_at = now();
            $log->is_resolved = false;
            $log->save();
        }

        return $response;
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Canonical host: 301-redirect www.inskola.net to https://inskola.net,
 * keeping the path and query string.
 *
 * Only the exact host "www.inskola.net" (case-insensitive) is redirected, so
 * localhost, 127.0.0.1, *.test, *.local, xampp and APP_URL hosts are untouched.
 */
class RedirectWwwToApex
{
    public const WWW_HOST = 'www.inskola.net';

    public const APEX_HOST = 'inskola.net';

    public const CANONICAL_ORIGIN = 'https://inskola.net';

    public function handle(Request $request, Closure $next): Response
    {
        if (strtolower($request->getHost()) === self::WWW_HOST) {
            return redirect()->to(self::CANONICAL_ORIGIN . $request->getRequestUri(), 301);
        }

        // Served from the apex host: always generate https://inskola.net URLs
        // (canonicals, sitemap, redirects), even behind a proxy that reports http.
        if (strtolower($request->getHost()) === self::APEX_HOST) {
            URL::forceRootUrl(self::CANONICAL_ORIGIN);
            URL::forceScheme('https');
        }

        return $next($request);
    }
}

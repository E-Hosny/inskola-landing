<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 301-redirect URLs with a trailing slash (/tutoring/math/, /blog/) to the same URL
 * without it, keeping the query string, so slash variants are not duplicate pages.
 *
 * Left untouched:
 * - the site root "/";
 * - requests other than GET/HEAD (a 301 would turn a POST into a GET and lose form data);
 * - real directories under public/ (e.g. /img/, /storage/), which nginx itself serves
 *   with a trailing slash and would redirect back, causing a loop.
 * The server is nginx, so the trailing-slash rule in public/.htaccess never runs.
 */
class RedirectTrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethodSafe() || ! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $uri = $request->getRequestUri();
        $path = parse_url($uri, PHP_URL_PATH);

        if (! is_string($path) || $path === '/' || ! str_ends_with($path, '/')) {
            return $next($request);
        }

        $trimmed = rtrim($path, '/');

        if ($trimmed === '' || is_dir(public_path(ltrim(rawurldecode($trimmed), '/')))) {
            return $next($request);
        }

        $query = parse_url($uri, PHP_URL_QUERY);
        $target = $trimmed.($query !== null && $query !== '' ? '?'.$query : '');

        return redirect()->to($target, 301);
    }
}

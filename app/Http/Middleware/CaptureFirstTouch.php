<?php

namespace App\Http\Middleware;

use App\Services\VisitSource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * First-touch visit source (see App\Services\VisitSource).
 *
 * Runs after the session is started. Only successful public GET page views
 * record a first touch; POST requests (including POST /contact), admin pages,
 * redirects (www / trailing slash, so the Referer is not lost to our own
 * redirect) and sitemap/robots are ignored. Nothing here may ever break a page.
 */
class CaptureFirstTouch
{
    public function __construct(private VisitSource $visitSource)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (! $this->shouldCapture($request, $response)) {
                return $response;
            }

            $this->visitSource->capture($request);

            $value = $this->visitSource->cookieValue($request);
            if ($value !== null && $request->cookie(VisitSource::COOKIE) !== $value) {
                $response->headers->setCookie(Cookie::create(
                    VisitSource::COOKIE,
                    $value,
                    now()->addMinutes(VisitSource::COOKIE_MINUTES),
                    '/',
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    Cookie::SAMESITE_LAX
                ));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function shouldCapture(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || ! $request->hasSession()) {
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'login', 'up', 'sitemap.xml', 'robots.txt')) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');

        return $contentType === '' || str_contains($contentType, 'text/html');
    }
}

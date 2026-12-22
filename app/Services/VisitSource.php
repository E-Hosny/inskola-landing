<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * First-touch visit source for contact leads.
 *
 * On the visitor's first public GET in a session, the campaign parameters
 * (utm_*, gclid, fbclid, ttclid) of the landing URL and the external referrer
 * (or "direct") are stored in the session and mirrored in a lightweight
 * first-party cookie (ik_ft). Later page views never overwrite them, so the
 * original source is still known when the visitor submits POST /contact.
 */
class VisitSource
{
    public const SESSION_KEY = 'ik_first_touch';

    public const COOKIE = 'ik_ft';

    /** Lifetime of the fallback cookie, in minutes (30 days). */
    public const COOKIE_MINUTES = 60 * 24 * 30;

    public const DIRECT = 'direct';

    /** Campaign / click-id parameters, with the max stored length of each. */
    public const PARAMS = [
        'utm_source' => 150,
        'utm_medium' => 150,
        'utm_campaign' => 150,
        'utm_term' => 150,
        'utm_content' => 150,
        'gclid' => 255,
        'fbclid' => 255,
        'ttclid' => 255,
    ];

    public const REFERRER_MAX = 500;

    /** Hosts that count as "our site" (an internal referrer is not a source). */
    private const OWN_HOSTS = ['inskola.net', 'www.inskola.net'];

    /** All stored keys, in column order. */
    public static function keys(): array
    {
        return array_merge(array_keys(self::PARAMS), ['referrer']);
    }

    /**
     * Record the first touch once per visitor. Called for public GET page views.
     */
    public function capture(Request $request): void
    {
        if ($this->stored($request) !== null) {
            return;
        }

        $this->put($request, $this->fromLanding($request));
    }

    /**
     * The visit source to save with a new lead: the stored first touch, or,
     * when nothing was stored (e.g. a direct POST without a prior page view),
     * what this request itself carries.
     */
    public function forContact(Request $request): array
    {
        return $this->stored($request) ?? $this->fromSubmission($request);
    }

    /** Stored first touch from the session, else from the fallback cookie. */
    public function stored(Request $request): ?array
    {
        if ($request->hasSession()) {
            $value = $request->session()->get(self::SESSION_KEY);
            if (is_array($value)) {
                return $this->normalizeStored($value);
            }
        }

        $cookie = $request->cookie(self::COOKIE);
        if (is_string($cookie) && $cookie !== '') {
            $decoded = json_decode($cookie, true);
            if (is_array($decoded)) {
                $data = $this->normalizeStored($decoded);
                if ($request->hasSession()) {
                    $request->session()->put(self::SESSION_KEY, $data);
                }

                return $data;
            }
        }

        return null;
    }

    /** The fallback cookie value for the stored first touch, or null. */
    public function cookieValue(Request $request): ?string
    {
        if (! $request->hasSession()) {
            return null;
        }

        $value = $request->session()->get(self::SESSION_KEY);

        return is_array($value) ? json_encode($this->normalizeStored($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
    }

    private function put(Request $request, array $data): void
    {
        if ($request->hasSession()) {
            $request->session()->put(self::SESSION_KEY, $data);
        }
    }

    /** First touch of a landing GET: query parameters + Referer header. */
    private function fromLanding(Request $request): array
    {
        $data = [];
        foreach (self::PARAMS as $key => $max) {
            $data[$key] = $this->cleanParam($request->query($key), $max);
        }

        $data['referrer'] = $this->externalReferrer($request->headers->get('referer'), $request) ?? self::DIRECT;

        return $data;
    }

    /**
     * Fallback for a submission with no stored first touch: parameters in the
     * POST query string or body, else in the submitted first-landing URL
     * (source_page, filled by the site's own landing tracker), else in a
     * same-site Referer URL. The referrer is only external when the Referer
     * header itself is external.
     */
    private function fromSubmission(Request $request): array
    {
        $sources = [];

        foreach (self::PARAMS as $key => $max) {
            $sources[$key] = $request->query($key) ?? $request->request->get($key);
        }

        $landing = $request->input('source_page');
        $landingQuery = is_string($landing) ? $this->queryOf($landing) : [];

        $referer = $request->headers->get('referer');
        $refererQuery = is_string($referer) && $this->externalReferrer($referer, $request) === null
            ? $this->queryOf($referer)
            : [];

        $data = [];
        foreach (self::PARAMS as $key => $max) {
            $data[$key] = $this->cleanParam($sources[$key] ?? null, $max)
                ?? $this->cleanParam($landingQuery[$key] ?? null, $max)
                ?? $this->cleanParam($refererQuery[$key] ?? null, $max);
        }

        $data['referrer'] = $this->externalReferrer($referer, $request) ?? self::DIRECT;

        return $data;
    }

    private function queryOf(string $url): array
    {
        $query = parse_url(trim($url), PHP_URL_QUERY);
        if (! is_string($query) || $query === '') {
            return [];
        }

        parse_str($query, $params);

        return $params;
    }

    /**
     * The cleaned external referrer URL, or null when the Referer is absent,
     * invalid or same-site.
     */
    private function externalReferrer(?string $referer, Request $request): ?string
    {
        if (! is_string($referer)) {
            return null;
        }

        $referer = trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $referer) ?? '');
        if ($referer === '' || ! preg_match('#^https?://#i', $referer)) {
            return null;
        }

        $host = parse_url($referer, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return null;
        }

        $host = strtolower(rtrim($host, '.'));
        $own = array_merge(self::OWN_HOSTS, [strtolower($request->getHost())]);

        if (in_array($host, $own, true)) {
            return null;
        }

        return Str::limit($referer, self::REFERRER_MAX, '');
    }

    private function cleanParam(mixed $value, int $max): ?string
    {
        if (is_int($value) || is_float($value)) {
            $value = (string) $value;
        }

        if (! is_string($value)) {
            return null;
        }

        if (! mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        $value = trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '');

        if ($value === '') {
            return null;
        }

        return Str::limit($value, $max, '');
    }

    /** Keep only known keys, cleaned, from a session/cookie array. */
    private function normalizeStored(array $value): array
    {
        $data = [];
        foreach (self::PARAMS as $key => $max) {
            $data[$key] = $this->cleanParam($value[$key] ?? null, $max);
        }

        $referrer = $value['referrer'] ?? null;
        $data['referrer'] = is_string($referrer) && $referrer !== ''
            ? Str::limit($referrer, self::REFERRER_MAX, '')
            : self::DIRECT;

        return $data;
    }
}

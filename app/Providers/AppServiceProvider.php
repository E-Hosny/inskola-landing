<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->expandSessionPricePlaceholders();

        // POST /contact: limited per IP (honeypot hits count too).
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute((int) config('contact.rate_limit_per_minute', 5))
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = __('messages.contact.too_many_requests');

                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => $message,
                        ], 429, $headers);
                    }

                    return back()->withErrors(['phone' => $message])->withHeaders($headers);
                });
        });

        // Set default locale to Arabic
        app()->setLocale('ar');
        
        // If no locale in session, set Arabic as default
        if (!session()->has('locale')) {
            session()->put('locale', 'ar');
        }
    }

    /**
     * Replace {price} in config('seo'), config('seo_pages') and config('platform_page') with the
     * single session price, so meta, bullets and WhatsApp text stay in sync.
     */
    private function expandSessionPricePlaceholders(): void
    {
        $price = (string) config('inskola.session_price');

        $expand = function ($value) use (&$expand, $price) {
            if (is_string($value)) {
                return str_replace('{price}', $price, $value);
            }

            if (is_array($value)) {
                return array_map($expand, $value);
            }

            return $value;
        };

        config([
            'seo' => $expand(config('seo')),
            'seo_pages' => $expand(config('seo_pages')),
            'platform_page' => $expand(config('platform_page')),
        ]);
    }
}
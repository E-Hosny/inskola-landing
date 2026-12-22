<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [
            \App\Http\Middleware\RedirectWwwToApex::class,
            \App\Http\Middleware\RedirectTrailingSlash::class,
        ]);

        // First-touch visit source for contact leads (session + lightweight cookie).
        $middleware->web(append: [
            \App\Http\Middleware\CaptureFirstTouch::class,
        ]);

        // Public lead form: it carries no authenticated state, and a CSRF/session failure
        // (expired session, cookie-blocking in-app browsers) must never lose a lead.
        // Protection is the honeypot + per-IP throttle on this route.
        $middleware->validateCsrfTokens(except: ['contact']);

        $middleware->alias([
            'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

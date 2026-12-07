<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\TrackVisitorMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'facebook/webhook',
            'facebook/webhook/*',
            'api/facebook/webhook',
            'api/facebook/webhook/*',
            'twilio/*',
            'api/twilio/*',
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin*') || $request->routeIs('admin.*')) {
                return route('admin.login');
            }
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

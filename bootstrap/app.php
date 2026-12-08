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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'parent' => \App\Http\Middleware\EnsureParent::class,
            'staff' => \App\Http\Middleware\EnsureStaff::class,
            'permission' => \App\Http\Middleware\EnsurePermission::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
        // Webhook de l'agrégateur de paiement : appelé de l'extérieur, sans jeton CSRF
        $middleware->validateCsrfTokens(except: ['paiement/notification/*']);
        $middleware->redirectGuestsTo(fn ($request) => $request->is('admin*') ? route('admin.login') : route('login'));
        $middleware->redirectUsersTo(fn ($request) => $request->user()?->estStaff() ? route('admin.dashboard') : route('espace.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

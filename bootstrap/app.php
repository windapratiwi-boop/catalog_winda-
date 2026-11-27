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
        $middleware->trustProxies(
    at: '*',
    headers: Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB
);
          $middleware->preventRequestForgery(except: [
            'midtrans/notifikasi'
        ]);
       $middleware->alias([
        'admin' => \App\Http\Middleware\PastikanAdmin::class,
    ]);

    // Tamu yang mencoba masuk area terkunci diantar ke login back office
    $middleware->redirectGuestsTo(fn () => route('back_office.login'));

       $middleware->web(append: [
        \App\Http\Middleware\SetBahasa::class,
    ]);

    $middleware->redirectGuestsTo(fn () => route('back_office.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

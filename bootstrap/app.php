<?php

use App\Http\Middleware\BootstrapRuntime;
use App\Http\Middleware\RequireAuthentication;
use App\Http\Middleware\WrapUnsafeRequestInTransaction;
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
        $middleware->web(
            prepend: [BootstrapRuntime::class],
            append: [WrapUnsafeRequestInTransaction::class],
        );

        $middleware->alias([
            'rec.auth' => RequireAuthentication::class,
        ]);

        $middleware->encryptCookies(except: [
            'kutisari_penatalayan_session',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

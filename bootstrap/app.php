<?php

use App\Http\Middleware\RestrictStudentAccess;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => RoleMiddleware::class,
        'restrict_student' => RestrictStudentAccess::class,
    ]);

    $middleware->append([
        \Illuminate\Http\Middleware\HandleCors::class,
    ]);

    $middleware->api([
        \Illuminate\Session\Middleware\StartSession::class, 
        \Illuminate\Routing\Middleware\ThrottleRequests::class . ':api',
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ]);
})

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


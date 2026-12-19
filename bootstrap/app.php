<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The pages are the same for every visitor: no session and no cookie.
        // So the server needs no .env file and no APP_KEY. The day a page needs
        // them (login, form handled by Laravel...), delete this line to get the
        // default "web" group back, and create a .env file with an APP_KEY.
        $middleware->group('web', [SubstituteBindings::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

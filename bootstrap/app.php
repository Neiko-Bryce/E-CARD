<?php
// bootstrap/app.php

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
        // Register your middleware aliases here
        $middleware->alias([
            'Administrator' => \App\Http\Middleware\AdministratorMiddleware::class,
            'Teacher' => \App\Http\Middleware\TeacherMiddleware::class,
            'Student' => \App\Http\Middleware\StudentMiddleware::class,
            // Add other middleware aliases as needed
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

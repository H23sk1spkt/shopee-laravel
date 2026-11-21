<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Laravel sẽ bỏ qua bước kiểm tra đối với các đường dẫn có chứa 2 api này
        $middleware->validateCsrfTokens(except: [
            'api/index',
            'api/cart',
        ]);
        $middleware->alias([
            'level' => \App\Http\Middleware\CheckLevel::class,
        ]);
        $middleware->redirectUsersTo('/index');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

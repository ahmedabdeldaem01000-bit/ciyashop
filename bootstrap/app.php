<?php
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // تسجيل الميدل وير الأساسي
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);

        // ✅ تسجيل الميدل وير المخصص باسم role
$middleware->alias([
    'role_id' => RoleMiddleware::class,
]);    })
    ->withExceptions(function (Exceptions $exceptions) {
        // هنا ممكن تضبط الاستثناءات المخصصة
    })
    ->create(); // ✅ دي لازم تكون آخر سطر

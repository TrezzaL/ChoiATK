<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        // Biarkan cookie JWT tetap dalam format JWT standar (signature sudah dijaga HMAC-SHA256 + HttpOnly)
        $middleware->encryptCookies(except: [
            App\Services\JwtService::COOKIE_NAME,
        ]);

        // Terapkan middleware sinkronisasi JWT 24 jam di grup web & pastikan jalan SEBELUM middleware 'auth'
        $middleware->web(append: [
            App\Http\Middleware\JwtSessionMiddleware::class,
        ]);
        $middleware->prependToPriorityList(
            Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            App\Http\Middleware\JwtSessionMiddleware::class,
        );

        // Daftarkan alias middleware untuk IsAdmin dan IsPelanggan agar bisa digunakan di route dengan nama 'admin' dan 'pelanggan'
        $middleware->alias([
            'admin' => App\Http\Middleware\IsAdmin::class,
            'pelanggan' => App\Http\Middleware\IsPelanggan::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || env('VERCEL')) {
    $app->useStoragePath('/tmp/storage');
}

return $app;

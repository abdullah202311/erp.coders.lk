<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = env('TRUSTED_PROXIES');
        $trustedHosts = env('APP_TRUSTED_HOSTS');
        $trustedProxyHeaders = env('TRUSTED_PROXY_HEADERS');

        if ($trustedProxies) {
            $middleware->trustProxies(
                at: $trustedProxies === '*' ? '*' : array_map('trim', explode(',', $trustedProxies)),
                headers: is_string($trustedProxyHeaders) && defined(Request::class.'::'.$trustedProxyHeaders)
                    ? constant(Request::class.'::'.$trustedProxyHeaders)
                    : null,
            );
        }

        if ($trustedHosts) {
            $middleware->trustHosts(
                at: array_map('trim', explode(',', $trustedHosts)),
                subdomains: true,
            );
        }

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

<?php

use App\Http\Middleware\AuditActivityMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
        $middleware->appendToGroup('web', AuditActivityMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi halaman kedaluwarsa. Silakan muat ulang halaman.'], 419);
            }

            $redirect = auth()->check() ? redirect()->back() : redirect()->route('login');

            return $redirect
                ->withInput($request->except('password', 'password_confirmation', '_token'))
                ->with('error', 'Sesi halaman telah diperbarui. Silakan coba kirim ulang formulir.');
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() === 419 && ! $request->expectsJson()) {
                $redirect = auth()->check() ? redirect()->back() : redirect()->route('login');

                return $redirect
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->with('error', 'Sesi halaman telah diperbarui. Silakan coba kirim ulang formulir.');
            }
        });
    })->create();

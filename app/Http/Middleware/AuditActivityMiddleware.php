<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuditActivityMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $userBefore = Auth::user();
        $response = $next($request);

        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $response;
        }

        try {
            $user = Auth::user() ?? $userBefore;
            $payload = $request->except(['_token', '_method', 'password', 'password_confirmation', 'gambar']);

            Log::channel(config('logging.default') === 'stderr' ? 'stderr' : 'audit')->info('PERUBAHAN_AKTIVITAS', [
                'waktu' => now()->format('Y-m-d H:i:s'),
                'user' => $user ? $user->name : 'Guest',
                'role' => $user ? $user->role : '-',
                'method' => $request->method(),
                'path' => '/'.$request->path(),
                'status' => $response->getStatusCode(),
                'ip' => $request->ip(),
                'data' => $payload,
            ]);
        } catch (\Throwable) {
            // Jangan ganggu alur aplikasi jika penyimpanan log tidak tersedia.
        }

        return $response;
    }
}

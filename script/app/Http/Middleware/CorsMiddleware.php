<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    /**
     * Determine if the given origin is allowed.
     */
    protected function isAllowedOrigin(?string $origin): bool
    {
        if (blank($origin)) {
            return false;
        }

        $parsed = parse_url($origin);
        $host = $parsed['host'] ?? '';

        if (empty($host)) {
            // Check schemes like capacitor://localhost or tauri://localhost
            return in_array($origin, ['capacitor://localhost', 'tauri://localhost', 'http://tauri.localhost', 'ionic://localhost'], true);
        }

        // Local dev
        if ($host === 'localhost' || $host === '127.0.0.1') {
            return true;
        }

        // Production domains
        if ($host === 'chowchak.com' || str_ends_with($host, '.chowchak.com')) {
            return true;
        }

        if ($host === 'vrsonisoft.com' || str_ends_with($host, '.vrsonisoft.com')) {
            return true;
        }

        return false;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->header('Origin');
        $allowedOrigin = $this->isAllowedOrigin($origin) ? $origin : null;

        // Handle preflight OPTIONS request
        if ($request->isMethod('OPTIONS')) {
            $response = response('', 204);
            if ($allowedOrigin) {
                $response->headers->set('Access-Control-Allow-Origin', $allowedOrigin);
                $response->headers->set('Access-Control-Allow-Credentials', 'true');
                $response->headers->set('Vary', 'Origin');
            }
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-TABLETRACK-KEY, X-Requested-With, Accept, Origin');
            $response->headers->set('Access-Control-Max-Age', '86400');
            return $response;
        }

        $response = $next($request);

        if ($allowedOrigin) {
            $response->headers->set('Access-Control-Allow-Origin', $allowedOrigin);
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
            $response->headers->set('Vary', 'Origin');
        }
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-TABLETRACK-KEY, X-Requested-With, Accept, Origin');

        return $response;
    }
}

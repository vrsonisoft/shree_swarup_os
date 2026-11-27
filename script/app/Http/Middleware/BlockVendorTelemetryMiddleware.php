<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockVendorTelemetryMiddleware
{
    /**
     * Block vendor telemetry, installer, maintenance kill-switch, and unauthenticated admin endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is(
            'check-env',
            'down/*',
            'up/*',
            'verify-purchase',
            'purchase-verified',
            'hide-review-modal/*',
            'install',
            'install/*',
            'update-database',
            'clear-cache',
            'refresh-cache',
            'admin/update-version/*'
        )) {
            abort(404);
        }

        return $next($request);
    }
}

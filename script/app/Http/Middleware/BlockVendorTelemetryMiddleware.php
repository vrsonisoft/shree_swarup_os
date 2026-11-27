<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockVendorTelemetryMiddleware
{
    /**
     * Block vendor telemetry, license verification, and remote kill-switch endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is(
            'check-env',
            'down/*',
            'up/*',
            'verify-purchase',
            'purchase-verified',
            'hide-review-modal/*'
        )) {
            abort(404);
        }

        return $next($request);
    }
}

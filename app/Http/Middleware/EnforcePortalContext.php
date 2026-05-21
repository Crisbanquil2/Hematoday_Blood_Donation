<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures auth() and views use the correct guard for the URL being visited.
 * Allows donor + admin to stay logged in at the same time in one browser.
 */
class EnforcePortalContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin', 'admin/*')) {
            Auth::shouldUse('admin');
        } elseif ($request->is('donor', 'donor/*')) {
            Auth::shouldUse('donor');
        }

        return $next($request);
    }
}

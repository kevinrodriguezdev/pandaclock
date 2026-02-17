<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DevAutoLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only run in local environment and if not already authenticated
        if (app()->isLocal() && !Auth::check()) {
            // Auto-login ID 1 (Admin)
            Auth::loginUsingId(1);
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AjaxAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            // If it's an AJAX request expecting JSON, return JSON response
            if ($request->expectsJson() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'message' => 'Silakan login terlebih dahulu',
                    'redirect' => route('login')
                ], 401);
            }
            
            // For regular requests, redirect to login
            return redirect()->route('login');
        }

        return $next($request);
    }
}

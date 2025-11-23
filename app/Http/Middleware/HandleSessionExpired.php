<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

class HandleSessionExpired
{
    public function handle(Request $request, Closure $next)
    {
        try {
            return $next($request);
        } catch (TokenMismatchException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired'], 419);
            }
            
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }
    }
}
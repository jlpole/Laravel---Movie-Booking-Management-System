<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('customer')->check() && Auth::guard('customer')->user()->role === 'customer') {

            return $next($request);
        }
        return redirect()->route('auth.login')->with('error', 'Unauthorized Access');

    }
}
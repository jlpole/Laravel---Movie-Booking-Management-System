<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('staff')->check() && Auth::guard('staff')->user()->role === 'staff') {

            return $next($request);
        }
        return redirect()->route('auth.login')->with('error', 'Unauthorized Access');

    }
}
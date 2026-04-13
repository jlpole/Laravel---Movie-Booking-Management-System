<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated with any guard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::guard('staff')->check()) {
            return redirect()->route('staff.dashboard');
        } elseif (Auth::guard('customer')->check()) {
            return redirect()->route('customer.dashboard');
        }

        // If not authenticated, allow access to the login page
        return $next($request);
    }
}

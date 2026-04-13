<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('admin')->user(); // Get the admin user

        if (!$user) {
            return redirect()->route('auth.login')->with('error', 'Please login first.');
        }

        // Block admins from accessing staff and customer pages
        if ($user->role === 'admin' && ($request->is('staff/*') || $request->is('customer/*'))) {
            return redirect()->route('admin.dashboard')->with('error', 'Admins cannot access these pages.');
        }

        return $next($request);
    }
}


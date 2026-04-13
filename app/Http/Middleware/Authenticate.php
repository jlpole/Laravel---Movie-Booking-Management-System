<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
{
    if (!$request->expectsJson()) {
        if ($request->is('admin') || $request->is('admin/*')) {
            return route('auth.login');
        } elseif ($request->is('staff') || $request->is('staff/*')) {
            return route('auth.login');
        } elseif ($request->is('customer') || $request->is('customer/*')) {
            return route('auth.login');
        }
        return route('auth.login'); // Default redirect to customer login
    }
    return null;
}

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        // Try to log in with default guard (users table)
        Log::info('Login attempt for username: ' . $request->username);

        if (Auth::attempt($credentials)) {
            $user = Auth::user(); // Get authenticated user

            // Assign correct guard after authentication
            if ($user->role === 'admin') {
                Auth::guard('admin')->login($user);
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'staff') {
                Auth::guard('staff')->login($user);
                return redirect()->route('staff.dashboard');
            } elseif ($user->role === 'customer') {
                Auth::guard('customer')->login($user);
                return redirect()->route('customer.dashboard');
            } else {
                Auth::logout(); // Logout in case of unknown role
                return back()->with('error', 'Invalid role.');
            }
        }

        Log::error('Invalid login attempt for username: ' . $request->username);
        return back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        Log::info('Logout initiated for user: ' . Auth::user()->username);
        

        // Logout from all guards
        $guards = ['admin', 'staff', 'customer', 'web'];
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }
        return redirect()->route('auth.login');
    }
}

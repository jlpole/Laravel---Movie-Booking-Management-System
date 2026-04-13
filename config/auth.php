<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'users', // Admins are stored in 'users' table
        ],
        'staff' => [
            'driver' => 'session',
            'provider' => 'users', // Staff also in 'users' table
        ],
        'customer' => [
            'driver' => 'session',
            'provider' => 'users', // Customers also in 'users' table
        ],
    ],

    'providers' => [
        'users' => [  // ✅ Corrected provider name
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Since all roles are in 'users' table
        ],
        'customers' => [ // Add a new provider for customers
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
    'staff' => [ // Add a new provider for customers
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
],




    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Here you may define the amount of seconds before a password confirmation
    | times out and the user is prompted to re-enter their password via the
    | confirmation screen. By default, the timeout lasts for three hours.
    |
    */
    'password_timeout' => 10800,

];

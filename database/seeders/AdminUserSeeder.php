<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder {
    public function run(): void {
        DB::table('users')->insert([
            'user_id'   => 1, // Ensure this matches the primary key in users table
            'username'  => 'admin@gmail.com',
            'password'  => Hash::make('admin123'), // Use Hash::make() instead of bcrypt()
            'role'      => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

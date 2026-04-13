<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id'); // Primary key
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'staff', 'customer']); // Roles for authentication
            $table->timestamps();
        });


    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};


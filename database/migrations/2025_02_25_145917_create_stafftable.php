<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id('staff_id'); // Primary key
            $table->string('staff_firstname', 100);
            $table->string('staff_lastname', 100);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('user_id'); // Ensure it matches the type in users table
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade'); // Correct reference
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};

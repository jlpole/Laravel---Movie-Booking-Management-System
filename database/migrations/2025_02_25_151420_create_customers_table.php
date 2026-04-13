<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id('customer_id'); // Primary Key
            $table->string('customer_firstname', 100);
            $table->string('customer_lastname', 100);
            $table->string('phone_number', 20)->unique();
            $table->unsignedBigInteger('user_id'); // Foreign Key Reference to Users Table
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade'); // Ensuring Referential Integrity
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

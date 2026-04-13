<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id('booking_id');
            $table->dateTime('booking_date');
            $table->dateTime('watching_date');
            $table->enum('booking_status', ['booked', 'watching', 'watched'])->default('booked');
            $table->unsignedBigInteger('movie_id');
            $table->unsignedBigInteger('user_id');
        
            $table->timestamps();
        
            // Foreign Key Constraints
            $table->foreign('movie_id')->references('movie_id')->on('movies')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }        
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};

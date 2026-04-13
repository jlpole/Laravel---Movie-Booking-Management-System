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
        Schema::create('movies', function (Blueprint $table) {
            $table->id('movie_id');
            $table->string('movie_name', 255);
            $table->text('movie_description');
            $table->enum('status', ['showing', 'not_showing']);
            $table->dateTime('start_time');
            $table->integer('duration');
            $table->decimal('price', 8, 2)->checkBetween(250, 600); // Price between 250 and 600
            $table->string('genre', 255);
            $table->string('movie_image', 255);
            $table->string('trailer_video', 255);
            $table->dateTime('end_time');
            $table->unsignedBigInteger('user_id'); // Add this line
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
        
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};

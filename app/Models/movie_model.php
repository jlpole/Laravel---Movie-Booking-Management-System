<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class movie_model extends Model
{
    use HasFactory;

    protected $table = 'movies'; // Table name

    protected $primaryKey = 'movie_id'; // Custom primary key

    public $timestamps = true; // Enable timestamps

    

    protected $fillable = [
        'movie_name',
        'movie_description',
        'status',
        'start_showing_days',    // Updated from start_time
        'duration',
        'price',
        'genre',
        'movie_image',
        'showing_times',
        'trailer_video',
        'end_showing_days',        // Updated from end_time
        'user_id',
    ];
    protected $casts = [
        'showing_times' => 'array', // Ensure JSON is cast to array
    ];

    /**
     * Relationship with User model (User who added the movie)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}

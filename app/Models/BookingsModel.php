<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingsModel extends Model
{
    use HasFactory;

    protected $table = 'booking';
    protected $primaryKey = 'booking_id';
    public $incrementing = true;

    protected $casts = [
        'booking_date' => 'datetime',
        'watching_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'booking_date',
        'watching_date',
        'watching_time',
        'movie_id',
        'customer_id',
        'staff_id',
        'booking_status',
        'seat_number',
        'ticket_quantity',
        'total_amount'
    ];
  

    // ✅ Corrected Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function staff()
{
    return $this->belongsTo(Staff::class, 'staff_id');
}


    public function movie()
    {
        return $this->belongsTo(movie_model::class, 'movie_id', 'movie_id');
    }
}

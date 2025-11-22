<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ConvertedBooking extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'client_name',
        'month_of_travel',
        'value_target',
        'probability',
        'booked_confirmed',
        'forecast',
        'number_of_pax',
        'running_total_bookings',
        'booking_date'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'booked_confirmed' => 'boolean',
        'value_target' => 'decimal:2',
        'running_total_bookings' => 'decimal:2',
    ];
}

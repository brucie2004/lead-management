<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ArrivalDate extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'client',
        'first_arrival_date',
        'travel_agent',
        'total_amount',
        'received_amount',
        'remaining_amount',
        'pr_status',
        'notes'
    ];

    protected $casts = [
        'first_arrival_date' => 'date',
        'total_amount' => 'decimal:2',
        'received_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];
}

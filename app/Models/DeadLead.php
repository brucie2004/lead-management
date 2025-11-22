<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeadLead extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'name',
        'enquiry_date',
        'consultant',
        'status',
        'client_feedback',
        'destination_service',
        'ticket',
        'hotel',
        'transportation',
        'client_type',
        'client_location',
        'value',
        'arrival_date',
        'check_in',
        'check_out',
        'airlines',
        'booking_nights',
        'arrival_flight_timings',
        'travel_dates',
        'leading_notes',
        'status_detail',
        'last_contact',
        'lead_source',
        'sub_note',
        'group_size'
    ];

    protected $casts = [
        'enquiry_date' => 'date',
        'arrival_date' => 'date',
        'check_in' => 'date',
        'check_out' => 'date',
        'last_contact' => 'date',
        'value' => 'decimal:2',
    ];
}

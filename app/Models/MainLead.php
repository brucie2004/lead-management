<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MainLead extends Model
{
     use HasFactory;

    protected $fillable = [
        'name', 'enquiry_date', 'consultant', 'status', 'destination_service',
        'client_type', 'client_location', 'value', 'travel_dates', 'leading_notes',
        'last_contact', 'lead_source', 'sub_note', 'group_size', 'color_status', 'is_active'
    ];

    protected $casts = [
        'enquiry_date' => 'date',
        'last_contact' => 'date',
    ];
}

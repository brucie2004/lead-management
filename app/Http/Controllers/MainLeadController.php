<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainLead;
use App\Models\ConvertedBooking;
use App\Models\DeadLead;

class MainLeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $leads = MainLead::where('is_active', true)->latest()->get();
        return view('main-leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
                return view('main-leads.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required',
            'enquiry_date' => 'required|date',
            'consultant' => 'required',
            'status' => 'required',
        ]);

        MainLead::create($request->all());

        return redirect()->route('main-leads.index')->with('success', 'Lead created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MainLead $mainLead)
    {
        return view('main-leads.show', compact('mainLead'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MainLead $mainLead)
    {
        return view('main-leads.edit', compact('mainLead'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MainLead $mainLead)
    {
         $request->validate([
            'name' => 'required',
            'enquiry_date' => 'required|date',
            'consultant' => 'required',
            'status' => 'required',
        ]);

        $mainLead->update($request->all());

        return redirect()->route('main-leads.index')->with('success', 'Lead updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MainLead $mainLead)
    {
         $mainLead->delete();
        return redirect()->route('main-leads.index')->with('success', 'Lead deleted successfully!');
    }

     public function convertToBooking($id)
    {
        $lead = MainLead::findOrFail($id);
        
        ConvertedBooking::create([
            'client_name' => $lead->name,
            'value_target' => $lead->value,
            'booking_date' => now(),
        ]);

        $lead->update(['is_active' => false]);

        return redirect()->route('converted-bookings.index')->with('success', 'Lead converted to booking!');
    }

    public function markAsDead($id)
    {
        $lead = MainLead::findOrFail($id);
        
        DeadLead::create([
            'name' => $lead->name,
            'enquiry_date' => $lead->enquiry_date,
            'consultant' => $lead->consultant,
            'status' => $lead->status,
            'destination_service' => $lead->destination_service,
            'client_type' => $lead->client_type,
            'client_location' => $lead->client_location,
            'value' => $lead->value,
        ]);

        $lead->update(['is_active' => false]);

        return redirect()->route('dead-leads.index')->with('success', 'Lead moved to dead leads!');
    }


}

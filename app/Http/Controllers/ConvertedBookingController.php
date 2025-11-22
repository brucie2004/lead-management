<?php

namespace App\Http\Controllers;

use App\Models\ConvertedBooking;
use Illuminate\Http\Request;

class ConvertedBookingController extends Controller
{
    public function index()
    {
        $bookings = ConvertedBooking::latest()->get();
        return view('converted-bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('converted-bookings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required',
            'month_of_travel' => 'required',
        ]);

        ConvertedBooking::create($request->all());

        return redirect()->route('converted-bookings.index')->with('success', 'Booking created successfully!');
    }

    public function show(ConvertedBooking $convertedBooking)
    {
        return view('converted-bookings.show', compact('convertedBooking'));
    }

    public function edit(ConvertedBooking $convertedBooking)
    {
        return view('converted-bookings.edit', compact('convertedBooking'));
    }

    public function update(Request $request, ConvertedBooking $convertedBooking)
    {
        $request->validate([
            'client_name' => 'required',
            'month_of_travel' => 'required',
        ]);

        $convertedBooking->update($request->all());

        return redirect()->route('converted-bookings.index')->with('success', 'Booking updated successfully!');
    }

    public function destroy(ConvertedBooking $convertedBooking)
    {
        $convertedBooking->delete();
        return redirect()->route('converted-bookings.index')->with('success', 'Booking deleted successfully!');
    }
}

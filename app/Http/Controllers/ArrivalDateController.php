<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArrivalDate;


class ArrivalDateController extends Controller
{
    
    public function index()
    {
        $arrivals = ArrivalDate::orderBy('first_arrival_date')->get();
        return view('arrival-dates.index', compact('arrivals'));
    }

    public function create()
    {
        return view('arrival-dates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client' => 'required',
            'first_arrival_date' => 'required|date',
        ]);

        ArrivalDate::create($request->all());

        return redirect()->route('arrival-dates.index')->with('success', 'Arrival date created successfully!');
    }

    public function show(ArrivalDate $arrivalDate)
    {
        return view('arrival-dates.show', compact('arrivalDate'));
    }

    public function edit(ArrivalDate $arrivalDate)
    {
        return view('arrival-dates.edit', compact('arrivalDate'));
    }

    public function update(Request $request, ArrivalDate $arrivalDate)
    {
        $request->validate([
            'client' => 'required',
            'first_arrival_date' => 'required|date',
        ]);

        $arrivalDate->update($request->all());

        return redirect()->route('arrival-dates.index')->with('success', 'Arrival date updated successfully!');
    }

    public function destroy(ArrivalDate $arrivalDate)
    {
        $arrivalDate->delete();
        return redirect()->route('arrival-dates.index')->with('success', 'Arrival date deleted successfully!');
    }
}

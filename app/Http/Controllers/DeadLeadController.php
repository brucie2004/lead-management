<?php

namespace App\Http\Controllers;

use App\Models\DeadLead;
use Illuminate\Http\Request;

class DeadLeadController extends Controller
{
    
    public function index()
    {
        $deadLeads = DeadLead::latest()->get();
        return view('dead-leads.index', compact('deadLeads'));
    }

    public function create()
    {
        return view('dead-leads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'enquiry_date' => 'required|date',
        ]);

        DeadLead::create($request->all());

        return redirect()->route('dead-leads.index')->with('success', 'Dead lead created successfully!');
    }

    public function show(DeadLead $deadLead)
    {
        return view('dead-leads.show', compact('deadLead'));
    }

    public function edit(DeadLead $deadLead)
    {
        return view('dead-leads.edit', compact('deadLead'));
    }

    public function update(Request $request, DeadLead $deadLead)
    {
        $request->validate([
            'name' => 'required',
            'enquiry_date' => 'required|date',
        ]);

        $deadLead->update($request->all());

        return redirect()->route('dead-leads.index')->with('success', 'Dead lead updated successfully!');
    }

    public function destroy(DeadLead $deadLead)
    {
        $deadLead->delete();
        return redirect()->route('dead-leads.index')->with('success', 'Dead lead deleted successfully!');
    }
}

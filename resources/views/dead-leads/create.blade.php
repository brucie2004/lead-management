<!-- resources/views/dead-leads/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Add Dead Lead</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('dead-leads.store') }}">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Client Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="enquiry_date" class="form-label">Enquiry Date *</label>
                        <input type="date" class="form-control" id="enquiry_date" name="enquiry_date" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="consultant" class="form-label">Consultant</label>
                        <input type="text" class="form-control" id="consultant" name="consultant">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <input type="text" class="form-control" id="status" name="status">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="destination_service" class="form-label">Destination / Service</label>
                        <input type="text" class="form-control" id="destination_service" name="destination_service">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="client_type" class="form-label">Client Type</label>
                        <select class="form-select" id="client_type" name="client_type">
                            <option value="">Select Type</option>
                            <option value="TO">TO - Tour Operator</option>
                            <option value="TA">TA - Travel Agency</option>
                            <option value="B2B">B2B - Business to Business</option>
                            <option value="D2C">D2C - Direct to Consumer</option>
                            <option value="MICE">MICE - Meetings & Events</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="value" class="form-label">Value ($)</label>
                        <input type="number" step="0.01" class="form-control" id="value" name="value">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="group_size" class="form-label">Group Size</label>
                        <input type="number" class="form-control" id="group_size" name="group_size">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="last_contact" class="form-label">Last Contact</label>
                        <input type="date" class="form-control" id="last_contact" name="last_contact">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="client_feedback" class="form-label">Client Feedback</label>
                <textarea class="form-control" id="client_feedback" name="client_feedback" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="leading_notes" class="form-label">Leading Notes</label>
                <textarea class="form-control" id="leading_notes" name="leading_notes" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('dead-leads.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Dead Lead</button>
            </div>
        </form>
    </div>
</div>
@endsection
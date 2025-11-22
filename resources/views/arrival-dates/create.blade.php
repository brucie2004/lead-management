@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Add Arrival Date</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('arrival-dates.store') }}">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="client" class="form-label">Client *</label>
                        <input type="text" class="form-control" id="client" name="client" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="first_arrival_date" class="form-label">First Arrival Date *</label>
                        <input type="date" class="form-control" id="first_arrival_date" name="first_arrival_date" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="travel_agent" class="form-label">Travel Agent</label>
                        <input type="text" class="form-control" id="travel_agent" name="travel_agent">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="pr_status" class="form-label">PR Status</label>
                        <input type="text" class="form-control" id="pr_status" name="pr_status">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="total_amount" class="form-label">Total Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="total_amount" name="total_amount">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="received_amount" class="form-label">Received Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="received_amount" name="received_amount">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="remaining_amount" class="form-label">Remaining Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="remaining_amount" name="remaining_amount">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('arrival-dates.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Arrival Date</button>
            </div>
        </form>
    </div>
</div>
@endsection
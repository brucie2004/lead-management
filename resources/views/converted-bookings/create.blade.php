@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Add New Booking</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('converted-bookings.store') }}">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="client_name" class="form-label">Client Name *</label>
                        <input type="text" class="form-control" id="client_name" name="client_name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="month_of_travel" class="form-label">Month of Travel *</label>
                        <input type="text" class="form-control" id="month_of_travel" name="month_of_travel" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="value_target" class="form-label">Value / Target ($)</label>
                        <input type="number" step="0.01" class="form-control" id="value_target" name="value_target">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="probability" class="form-label">Probability (%)</label>
                        <input type="number" min="0" max="100" class="form-control" id="probability" name="probability">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="number_of_pax" class="form-label">Number of Pax</label>
                        <input type="number" class="form-control" id="number_of_pax" name="number_of_pax">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="forecast" class="form-label">Forecast</label>
                        <input type="text" class="form-control" id="forecast" name="forecast">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="running_total_bookings" class="form-label">Running Total Bookings ($)</label>
                        <input type="number" step="0.01" class="form-control" id="running_total_bookings" name="running_total_bookings">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="booking_date" class="form-label">Booking Date</label>
                        <input type="date" class="form-control" id="booking_date" name="booking_date">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Booked / Confirmed</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="booked_confirmed" name="booked_confirmed" value="1">
                            <label class="form-check-label" for="booked_confirmed">
                                Mark as Confirmed
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('converted-bookings.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection
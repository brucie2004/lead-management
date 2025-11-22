@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ \App\Models\MainLead::where('is_active', true)->count() }}</h4>
                        <p class="mb-0">Active Leads</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ \App\Models\ConvertedBooking::count() }}</h4>
                        <p class="mb-0">Converted Bookings</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ \App\Models\ArrivalDate::count() }}</h4>
                        <p class="mb-0">Arrival Dates</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-plane fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ \App\Models\DeadLead::count() }}</h4>
                        <p class="mb-0">Dead Leads</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-ban fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('main-leads.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Add New Lead
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('converted-bookings.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>Add Booking
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('arrival-dates.create') }}" class="btn btn-warning w-100">
                            <i class="fas fa-plus me-2"></i>Add Arrival Date
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('dead-leads.create') }}" class="btn btn-danger w-100">
                            <i class="fas fa-plus me-2"></i>Add Dead Lead
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
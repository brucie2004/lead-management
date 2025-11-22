@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Main Leads</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('main-leads.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Lead
        </a>
    </div>
</div>

<!-- Color Legend -->
<div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">Color Status Legend</h6>
        <div class="d-flex flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="color-box bg-white border" style="width: 20px; height: 20px; margin-right: 5px;"></div>
                <small>White - Open / KPI: Turning</small>
            </div>
            <div class="d-flex align-items-center">
                <div class="color-box bg-warning" style="width: 20px; height: 20px; margin-right: 5px;"></div>
                <small>Yellow - Has received proposal</small>
            </div>
            <div class="d-flex align-items-center">
                <div class="color-box bg-success" style="width: 20px; height: 20px; margin-right: 5px;"></div>
                <small>Green - 80% Positive to Book</small>
            </div>
            <div class="d-flex align-items-center">
                <div class="color-box bg-info" style="width: 20px; height: 20px; margin-right: 5px;"></div>
                <small>Blue - Done / Booked</small>
            </div>
            <div class="d-flex align-items-center">
                <div class="color-box bg-danger" style="width: 20px; height: 20px; margin-right: 5px;"></div>
                <small>Red - DEAD</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Enquiry Date</th>
                        <th>Consultant</th>
                        <th>Status</th>
                        <th>Destination</th>
                        <th>Client Type</th>
                        <th>Location</th>
                        <th>Value</th>
                        <th>Last Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        @php
                            $bgColor = match($lead->color_status) {
                                'yellow' => 'bg-warning',
                                'green' => 'bg-success',
                                'blue' => 'bg-info',
                                'red' => 'bg-danger',
                                default => 'bg-white',
                            };
                            $textColor = in_array($lead->color_status, ['white']) ? 'text-dark' : 'text-white';
                        @endphp
                        <tr class="{{ $bgColor }} {{ $textColor }}">
                            <td><strong>{{ $lead->name }}</strong></td>
                            <td>{{ $lead->enquiry_date->format('M d, Y') }}</td>
                            <td>{{ $lead->consultant }}</td>
                            <td>{{ $lead->status }}</td>
                            <td>{{ $lead->destination_service }}</td>
                            <td>{{ $lead->client_type }}</td>
                            <td>{{ $lead->client_location }}</td>
                            <td>
                                @if($lead->value)
                                    ${{ number_format($lead->value, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($lead->last_contact)
                                    {{ $lead->last_contact->format('M d, Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('main-leads.edit', $lead) }}" class="btn btn-outline-light">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('main-leads.convert', $lead) }}" class="btn btn-outline-light" onclick="return confirmAction('Convert to booking?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="{{ route('main-leads.dead', $lead) }}" class="btn btn-outline-light" onclick="return confirmAction('Mark as dead?')">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                    <form action="{{ route('main-leads.destroy', $lead) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-light" onclick="return confirmAction('Delete lead?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No leads found. <a href="{{ route('main-leads.create') }}">Create your first lead</a></p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
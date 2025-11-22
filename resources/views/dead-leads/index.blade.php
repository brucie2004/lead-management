@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dead Leads</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('dead-leads.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Dead Lead
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>Name</th>
                        <th>Enquiry Date</th>
                        <th>Consultant</th>
                        <th>Status</th>
                        <th>Destination</th>
                        <th>Client Type</th>
                        <th>Value</th>
                        <th>Arrival Date</th>
                        <th>Last Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deadLeads as $lead)
                        <tr class="bg-danger bg-opacity-10">
                            <td><strong>{{ $lead->name }}</strong></td>
                            <td>{{ $lead->enquiry_date->format('M d, Y') }}</td>
                            <td>{{ $lead->consultant }}</td>
                            <td>{{ $lead->status }}</td>
                            <td>{{ $lead->destination_service }}</td>
                            <td>{{ $lead->client_type }}</td>
                            <td>
                                @if($lead->value)
                                    ${{ number_format($lead->value, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($lead->arrival_date)
                                    {{ $lead->arrival_date->format('M d, Y') }}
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
                                    <a href="{{ route('dead-leads.edit', $lead) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('dead-leads.destroy', $lead) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirmAction('Delete dead lead?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-ban fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No dead leads found. <a href="{{ route('dead-leads.create') }}">Add a dead lead</a></p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
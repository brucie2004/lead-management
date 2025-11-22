@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Arrival Dates</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('arrival-dates.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Arrival Date
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-warning">
                    <tr>
                        <th>Client</th>
                        <th>First Arrival Date</th>
                        <th>Travel Agent</th>
                        <th>Total Amount</th>
                        <th>Received Amount</th>
                        <th>Remaining Amount</th>
                        <th>PR Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($arrivals as $arrival)
                        @php
                            $isUpcoming = $arrival->first_arrival_date >= now();
                            $isToday = $arrival->first_arrival_date->isToday();
                        @endphp
                        <tr class="@if($isToday) table-warning @elseif($isUpcoming) table-info @endif">
                            <td><strong>{{ $arrival->client }}</strong></td>
                            <td>
                                @if($isToday)
                                    <span class="badge bg-warning text-dark">TODAY</span><br>
                                @elseif($isUpcoming)
                                    <span class="badge bg-primary">UPCOMING</span><br>
                                @endif
                                {{ $arrival->first_arrival_date->format('M d, Y') }}
                            </td>
                            <td>{{ $arrival->travel_agent ?? '-' }}</td>
                            <td>
                                @if($arrival->total_amount)
                                    ${{ number_format($arrival->total_amount, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($arrival->received_amount)
                                    ${{ number_format($arrival->received_amount, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($arrival->remaining_amount)
                                    <strong class="text-danger">${{ number_format($arrival->remaining_amount, 2) }}</strong>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $arrival->pr_status ?? '-' }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('arrival-dates.edit', $arrival) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('arrival-dates.destroy', $arrival) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirmAction('Delete arrival date?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-plane fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No arrival dates found. <a href="{{ route('arrival-dates.create') }}">Add your first arrival date</a></p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
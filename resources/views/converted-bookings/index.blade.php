@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Converted Bookings</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('converted-bookings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Booking
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-success">
                    <tr>
                        <th>Client Name</th>
                        <th>Month of Travel</th>
                        <th>Value / Target</th>
                        <th>Probability</th>
                        <th>Booked / Confirmed</th>
                        <th>Forecast</th>
                        <th>Number of Pax</th>
                        <th>Running Total</th>
                        <th>Booking Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->client_name }}</strong></td>
                            <td>{{ $booking->month_of_travel }}</td>
                            <td>
                                @if($booking->value_target)
                                    ${{ number_format($booking->value_target, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($booking->probability)
                                    {{ $booking->probability }}%
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($booking->booked_confirmed)
                                    <span class="badge bg-success">Confirmed</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $booking->forecast ?? '-' }}</td>
                            <td>{{ $booking->number_of_pax ?? '-' }}</td>
                            <td>
                                @if($booking->running_total_bookings)
                                    ${{ number_format($booking->running_total_bookings, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($booking->booking_date)
                                    {{ $booking->booking_date->format('M d, Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('converted-bookings.edit', $booking) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('converted-bookings.destroy', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirmAction('Delete booking?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No converted bookings found. <a href="{{ route('converted-bookings.create') }}">Create your first booking</a></p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
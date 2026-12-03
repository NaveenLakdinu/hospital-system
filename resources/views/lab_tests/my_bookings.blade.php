@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">My Lab Test Bookings</h3>
            <p class="text-muted small mb-0">Track specimen collection, diagnostic progress, and laboratory remarks.</p>
        </div>
        <a href="{{ route('lab-tests.index') }}" class="btn btn-primary rounded-pill px-4">+ Book New Test</a>
    </div>

    @error('booking')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Reference No</th>
                            <th>Category</th>
                            <th>Test Name</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                            <th>Clinical / Staff Notes</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-primary fs-6">{{ $booking->reference_no }}</span>
                            </td>
                            <td><span class="badge bg-secondary">{{ $booking->category }}</span></td>
                            <td class="fw-bold">{{ $booking->test_name }}</td>
                            <td>
                                <div>{{ $booking->booking_date?->format('M d, Y') ?? $booking->booking_date }}</div>
                                @if($booking->completed_at)
                                    <small class="text-success fw-semibold">Completed: {{ $booking->completed_at->format('M d, H:i') }}</small>
                                @endif
                            </td>
                            <td>
                                @if($booking->status === 'Completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($booking->status === 'Sample Collected')
                                    <span class="badge" style="background-color: #7c3aed; color: #fff;">Sample Collected</span>
                                @elseif($booking->status === 'Confirmed')
                                    <span class="badge bg-info text-dark">Confirmed</span>
                                @elseif($booking->status === 'Pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                            <td>
                                @if ($booking->completed_at && $booking->result !== null)
                                    <div class="p-2 bg-light rounded-3 small border text-dark">{{ $booking->result }}</div>
                                @elseif(!$booking->consultation_id && $booking->staff_notes)
                                    <div class="p-2 bg-light rounded-3 small border text-dark" style="max-width: 260px;">
                                        {{ $booking->staff_notes }}
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if(in_array($booking->status, ['Pending', 'Confirmed']))
                                    <form action="{{ route('lab.cancel', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this lab test booking?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            Cancel Booking
                                        </button>
                                    </form>
                                @elseif($booking->status === 'Completed')
                                    <span class="badge bg-light text-success border border-success">Ready</span>
                                @elseif($booking->status === 'Sample Collected')
                                    <span class="text-muted small">In Analysis</span>
                                @else
                                    <span class="text-muted small">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="fs-4 mb-2">🧪</div>
                                <div class="fw-semibold">No lab test bookings found.</div>
                                <small>Book your diagnostic tests online anytime.</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

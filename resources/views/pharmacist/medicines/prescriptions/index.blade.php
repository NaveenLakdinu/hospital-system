@extends('layouts.pharmacy')

@section('content')
<div class="card card-modern p-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <h2 class="h5 fw-bold mb-0">Prescriptions</h2>
        <div class="btn-group" aria-label="Prescription status">
            <a class="btn {{ $dispensed ? 'btn-outline-secondary' : 'btn-teal' }}"
               href="{{ route('pharmacist.clinical-prescriptions.index') }}" @unless ($dispensed) aria-current="page" @endunless>Pending</a>
            <a class="btn {{ $dispensed ? 'btn-teal' : 'btn-outline-secondary' }}"
               href="{{ route('pharmacist.clinical-prescriptions.index', ['status' => 'dispensed']) }}" @if ($dispensed) aria-current="page" @endif>Dispensed</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">Prescription</th>
                    <th scope="col">Patient</th>
                    <th scope="col">Prescribing doctor</th>
                    <th scope="col">Prescribed on</th>
                    <th scope="col">Medicine lines</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($prescriptions as $prescription)
                    <tr>
                        <th scope="row">#{{ $prescription->id }}</th>
                        <td>{{ $prescription->patient?->name ?? 'Unavailable' }}</td>
                        <td>{{ $prescription->doctor?->user?->name ?? 'Unavailable' }}</td>
                        <td>{{ $prescription->created_at?->format('d M Y, H:i') }}</td>
                        <td>{{ $prescription->items_count }}</td>
                        <td>
                            <span class="badge {{ $prescription->isDispensed() ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $prescription->isDispensed() ? 'Dispensed' : 'Pending' }}
                            </span>
                        </td>
                        <td><a class="btn btn-sm btn-outline-secondary rounded-3"
                               href="{{ route('pharmacist.clinical-prescriptions.show', $prescription) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No {{ $dispensed ? 'dispensed' : 'pending' }} prescriptions.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($prescriptions->hasPages())
        <div class="mt-3">{{ $prescriptions->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection

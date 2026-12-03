@extends('layouts.pharmacy')

@section('content')
<div class="card card-modern p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h2 class="h5 fw-bold">Prescription #{{ $prescription->id }}</h2>
            <span class="badge {{ $prescription->isDispensed() ? 'bg-success' : 'bg-warning text-dark' }}">
                {{ $prescription->isDispensed() ? 'Dispensed' : 'Pending' }}
            </span>
        </div>
        <a href="{{ route('pharmacist.clinical-prescriptions.index', $prescription->isDispensed() ? ['status' => 'dispensed'] : []) }}"
           class="btn btn-sm btn-outline-secondary rounded-3">Back to Prescriptions</a>
    </div>
    <dl class="row">
        <dt class="col-sm-3">Patient</dt><dd class="col-sm-9">{{ $prescription->patient?->name ?? 'Unavailable' }}</dd>
        <dt class="col-sm-3">Prescribing doctor</dt><dd class="col-sm-9">{{ $prescription->doctor?->user?->name ?? 'Unavailable' }}</dd>
        <dt class="col-sm-3">Prescribed on</dt><dd class="col-sm-9">{{ $prescription->created_at?->format('d M Y, H:i') }}</dd>
        @if ($prescription->instructions)
            <dt class="col-sm-3">Instructions</dt><dd class="col-sm-9">{{ $prescription->instructions }}</dd>
        @endif
        @if ($prescription->isDispensed())
            <dt class="col-sm-3">Dispensed on</dt><dd class="col-sm-9">{{ $prescription->dispensed_at->format('d M Y, H:i') }}</dd>
            <dt class="col-sm-3">Dispensed by</dt><dd class="col-sm-9">{{ $prescription->dispenser?->name ?? 'Unavailable' }}</dd>
        @endif
    </dl>

    @unless ($prescription->isDispensed())
        <form method="POST" action="{{ route('pharmacist.clinical-prescriptions.dispense', $prescription) }}">
            @csrf
            @method('PATCH')
    @endunless
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr>
                    <th scope="col">Medicine</th><th scope="col">Dosage</th><th scope="col">Frequency</th>
                    <th scope="col">Duration</th><th scope="col">Instructions</th><th scope="col">Quantity</th>
                </tr></thead>
                <tbody>
                    @forelse ($prescription->items as $item)
                        <tr>
                            <th scope="row">{{ $item->medicine_name }}</th>
                            <td>{{ $item->dosage }}</td><td>{{ $item->frequency }}</td><td>{{ $item->duration }}</td>
                            <td>{{ $item->instructions ?? '—' }}</td>
                            <td>
                                @if ($item->quantity === null && ! $prescription->isDispensed())
                                    <label class="visually-hidden" for="quantity-{{ $item->id }}">Confirmed quantity for {{ $item->medicine_name }}</label>
                                    <input class="form-control form-control-sm" id="quantity-{{ $item->id }}" name="quantities[{{ $item->id }}]"
                                           type="number" min="1" max="2147483647" required placeholder="Confirm units"
                                           value="{{ is_scalar(old('quantities.'.$item->id)) ? old('quantities.'.$item->id) : '' }}">
                                @else
                                    {{ $item->quantity ?? '—' }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No medicine lines recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @unless ($prescription->isDispensed())
            @if ($prescription->patient && $prescription->items->isNotEmpty())
                @if ($prescription->items->contains('quantity', null))
                    <p class="text-muted small">Confirm any quantity the doctor left blank before dispensing.</p>
                @endif
                <button class="btn btn-teal rounded-3" type="submit">Dispense Prescription</button>
            @endif
        </form>
    @endunless
</div>
@endsection

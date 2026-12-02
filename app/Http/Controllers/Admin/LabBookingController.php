<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LabTestBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LabBookingController extends Controller
{
    /**
     * Display a listing of lab test bookings with search and filters.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $totalCount = LabTestBooking::count();
        $pendingCount = LabTestBooking::whereIn('status', ['Pending', 'pending'])->count();
        $sampleCollectedCount = LabTestBooking::whereIn('status', ['Sample Collected', 'sample_collected'])->count();
        $completedCount = LabTestBooking::whereIn('status', ['Completed', 'completed'])->count();
        $confirmedCount = LabTestBooking::whereIn('status', ['Confirmed', 'confirmed'])->count();
        $cancelledCount = LabTestBooking::whereIn('status', ['Cancelled', 'cancelled'])->count();

        $query = LabTestBooking::with('user')
            ->orderBy('booking_date', 'desc')
            ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhere('test_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $rawStatus = (string) $request->input('status');
            $normalizedStatus = LabTestBooking::normalizeStatus($rawStatus);
            $query->where(function ($q) use ($normalizedStatus, $rawStatus) {
                $q->where('status', $normalizedStatus)
                    ->orWhere('status', $rawStatus);
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->input('date'));
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.lab-bookings.index', compact(
            'bookings',
            'totalCount',
            'pendingCount',
            'sampleCollectedCount',
            'completedCount',
            'confirmedCount',
            'cancelledCount'
        ));
    }

    /**
     * Update the status and staff notes of a lab test booking.
     */
    public function updateStatus(Request $request, LabTestBooking $labBooking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'staff_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $normalizedStatus = LabTestBooking::parseStatus($validated['status']);
        if ($normalizedStatus === null) {
            throw ValidationException::withMessages(['status' => 'Select a valid lab booking status.']);
        }

        $attributes = [
            'status' => $normalizedStatus,
        ];

        if (array_key_exists('staff_notes', $validated)) {
            $attributes['staff_notes'] = $validated['staff_notes'];
        }

        if ($normalizedStatus === LabTestBooking::STATUS_COMPLETED && ! $labBooking->completed_at) {
            $attributes['completed_at'] = now();
        }

        $labBooking->update($attributes);

        return back()->with('success', "Lab test booking #{$labBooking->reference_no} updated to {$normalizedStatus}.");
    }

    /**
     * Remove or cancel a lab test booking.
     */
    public function destroy(LabTestBooking $labBooking): RedirectResponse
    {
        $ref = $labBooking->reference_no;
        $labBooking->delete();

        return back()->with('success', "Lab test booking #{$ref} has been removed successfully.");
    }
}

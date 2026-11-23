<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LabTestBooking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabBookingController extends Controller
{
    /**
     * Display a listing of lab test bookings with search and filters.
     */
    public function index(Request $request): View
    {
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
}

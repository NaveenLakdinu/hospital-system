<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display the nurse triage portal, vitals queue, and approved patients.
     */
    public function index(Request $request)
    {
        $nurse = Auth::user();
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

        // 1. Pending Nurse Check-in Queue (awaiting vitals)
        $pendingAppointments = Appointment::with(['patient', 'doctor.user', 'vitalSign', 'approvedBy'])
            ->pendingNurse()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('token_number', 'like', "%{$search}%")
                      ->orWhere('appointment_number', 'like', "%{$search}%")
                      ->orWhereHas('patient', function ($pq) use ($search) {
                          $pq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('appointment_date', 'asc')
            ->orderBy('token_number', 'asc')
            ->get();

        // 2. Approved & Forwarded to Doctor Queue (vitals completed)
        $approvedAppointments = Appointment::with(['patient', 'doctor.user', 'vitalSign', 'approvedBy'])
            ->readyForDoctor()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('token_number', 'like', "%{$search}%")
                      ->orWhere('appointment_number', 'like', "%{$search}%")
                      ->orWhereHas('patient', function ($pq) use ($search) {
                          $pq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->latest('nurse_approved_at')
            ->get();

        // KPI Counts
        $pendingCount = Appointment::pendingNurse()->count();
        $approvedCount = Appointment::readyForDoctor()->count();
        $totalToday = Appointment::whereDate('appointment_date', Carbon::today())->count();

        // Backwards compatibility for existing views
        $todayAppointments = $pendingAppointments;
        $waitingCount = $pendingCount;
        $completedCount = $approvedCount;

        return view('nurse.profile', compact(
            'nurse',
            'pendingAppointments',
            'approvedAppointments',
            'pendingCount',
            'approvedCount',
            'totalToday',
            'search',
            'todayAppointments',
            'waitingCount',
            'completedCount'
        ));
    }
}

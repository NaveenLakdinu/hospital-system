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
     * Display the nurse portal and today's appointments queue.
     */
    public function index(Request $request)
    {
        $nurse = Auth::user();

        $todayAppointments = Appointment::with(['patient', 'doctor.user', 'vitalSign'])
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time', 'asc')
            ->orderBy('token_number', 'asc')
            ->get();

        $totalToday = $todayAppointments->count();
        $waitingCount = $todayAppointments->filter(fn($apt) => strtolower($apt->status) === 'waiting')->count();
        $completedCount = $todayAppointments->filter(fn($apt) => in_array(strtolower($apt->status), ['completed', 'vitals_done', 'consulted']))->count();

        return view('nurse.profile', compact(
            'nurse',
            'todayAppointments',
            'totalToday',
            'waitingCount',
            'completedCount'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * Display all clinic appointments with dynamic filters.
     */
    public function index(Request $request)
    {
        $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'doctor_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'max:25'],
        ]);

        $query = Appointment::with(['patient', 'doctor.user', 'approvedBy', 'vitalSign']);

        // Filter by Specific Date
        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->input('date'));
        }

        // Filter by Doctor
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->input('doctor_id'));
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $appointments = $query->latest('appointment_date')
            ->latest('appointment_time')
            ->paginate(15)
            ->withQueryString();

        $doctors = Doctor::has('user')->with('user')->get();

        return view('admin.appointments.index', compact('appointments', 'doctors'));
    }

    /**
     * Update appointment status (e.g. Completed or Cancelled).
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $status = $request->validate(['status' => ['required', 'in:Pending,Confirmed,waiting,Completed,Cancelled']])['status'];

        DB::transaction(function () use ($appointment, $status) {
            $locked = Appointment::lockForUpdate()->findOrFail($appointment->id);
            if (! in_array($status, $locked->administrativeStatuses(), true)) {
                throw ValidationException::withMessages(['status' => 'That appointment status change is not allowed.']);
            }

            $locked->update(['status' => $status]);
        }, 3);

        return back()->with('success', "Appointment #{$appointment->appointment_number} status updated to {$status}.");
    }
}

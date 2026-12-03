<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ClinicSetting;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    /**
     * Show the appointment booking form for a specific doctor.
     */
    public function create(Doctor $doctor)
    {
        $doctor->load(['user', 'schedules' => function ($q) {
            $q->where('is_active', true);
        }]);

        $maxBookingDate = $this->maxBookingDate();

        return view('appointments.book', compact('doctor', 'maxBookingDate'));
    }

    /**
     * Store a newly created appointment in database.
     */
    public function store(Request $request, Doctor $doctor)
    {
        if (ClinicSetting::getValue('allow_online_booking', '1') === '0') {
            return back()->withInput()->withErrors([
                'online_booking' => 'Online appointment booking is currently paused by clinic administration. Please contact the clinic desk directly at ' . (ClinicSetting::getValue('clinic_phone', '+94 37 227 1234')) . '.',
            ]);
        }

        $validated = $request->validate([
            'appointment_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'reason_for_visit' => ['nullable', 'string', 'max:500'],
        ]);

        $bookingDate = Carbon::parse($request->appointment_date);
        $maxBookingDate = $this->maxBookingDate();

        if ($maxBookingDate && $bookingDate->toDateString() > $maxBookingDate) {
            throw ValidationException::withMessages(['appointment_date' => "Select a date on or before {$maxBookingDate}."]);
        }

        $dayOfWeek = $bookingDate->format('l');

        $configuredCap = (int) ClinicSetting::getValue('max_tokens_per_session', '0');

        $tokenNumber = DB::transaction(function () use ($doctor, $dayOfWeek, $validated, $bookingDate, $configuredCap) {
            $lockedDoctor = Doctor::lockForUpdate()->findOrFail($doctor->id);
            $schedule = $lockedDoctor->schedules()
                ->where('day_of_week', $dayOfWeek)
                ->where('is_active', true)
                ->orderBy('id')
                ->first();

            if (! $schedule) {
                throw ValidationException::withMessages([
                    'appointment_date' => "Dr. {$doctor->user?->name} is not available on {$dayOfWeek}s. Please choose an available clinic day.",
                ]);
            }

            $capacity = $configuredCap > 0 ? min($configuredCap, $schedule->max_patients) : $schedule->max_patients;
            $appointments = Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', $bookingDate->toDateString());

            $activeCount = (clone $appointments)->where('status', '!=', 'Cancelled')->count();
            if ($activeCount >= $capacity) {
                throw ValidationException::withMessages([
                    'appointment_date' => "All appointment tokens for this date are fully booked ({$capacity}/{$capacity}). Please pick another date.",
                ]);
            }

            $tokenNumber = ((int) $appointments->max('token_number')) + 1;

            Appointment::create([
                'appointment_number' => 'APP-'.now()->format('Ymd').'-'.strtoupper(Str::random(12)),
                'patient_id' => Auth::id(),
                'doctor_id' => $doctor->id,
                'appointment_date' => $bookingDate->toDateString(),
                'appointment_time' => $schedule->start_time,
                'token_number' => $tokenNumber,
                'reason_for_visit' => $validated['reason_for_visit'] ?? null,
                'status' => 'Pending',
            ]);

            return $tokenNumber;
        }, 3);

        return redirect()->route('appointments.index')->with(
            'success',
            "Appointment reserved successfully! Token #{$tokenNumber}. Please check in at the Nurse Counter upon arrival for vital signs verification before your consultation."
        );
    }

    /**
     * Display authenticated patient's appointments.
     */
    public function myAppointments()
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with('doctor.user')
            ->latest('appointment_date')
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Cancel an appointment.
     */
    public function cancel(Appointment $appointment)
    {
        if ($appointment->patient_id !== Auth::id()) {
            abort(403);
        }

        $cancelled = Appointment::whereKey($appointment->id)
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->whereNull('nurse_approved_at')
            ->whereNull('consultation_started_at')
            ->update(['status' => 'Cancelled']);

        if (! $cancelled) {
            return back()->withErrors(['appointment' => 'This appointment can no longer be cancelled.']);
        }

        return back()->with('success', 'Appointment cancelled successfully.');
    }
    private function maxBookingDate(): ?string
    {
        $days = (int) ClinicSetting::getValue('advance_booking_days', '0');

        return $days > 0 ? now()->addDays($days)->toDateString() : null;
    }
}

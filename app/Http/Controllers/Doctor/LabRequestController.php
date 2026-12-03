<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\LabTestBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LabRequestController extends Controller
{
    public function store(Request $request, Consultation $consultation): RedirectResponse
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor && $consultation->doctor_id === $doctor->id, 404);

        $data = $request->validate([
            'test_name' => ['required_without:complete_consultation', 'nullable', 'string', 'max:255'],
            'complete_consultation' => ['sometimes', 'boolean'],
        ]);

        $testName = $data['test_name'] ?? null;
        $complete = (bool) ($data['complete_consultation'] ?? false);
        if ($testName === null && ! $complete) {
            throw ValidationException::withMessages(['test_name' => 'Enter a test name.']);
        }

        DB::transaction(function () use ($consultation, $doctor, $testName, $complete) {
            $appointment = Appointment::where('doctor_id', $doctor->id)
                ->lockForUpdate()->findOrFail($consultation->appointment_id);
            $saved = Consultation::whereBelongsTo($appointment)
                ->where('doctor_id', $doctor->id)->where('patient_id', $appointment->patient_id)
                ->findOrFail($consultation->id);
            abort_unless($appointment->canStartConsultation() && $appointment->consultation_started_at, 403);

            if ($testName !== null) {
                if ($saved->labBookings()->whereRaw('LOWER(test_name) = ?', [mb_strtolower($testName)])->exists()) {
                    throw ValidationException::withMessages(['test_name' => 'This test has already been requested for this consultation.']);
                }

                $saved->labBookings()->create([
                    'user_id' => $appointment->patient_id,
                    'reference_no' => 'LAB-'.strtoupper(Str::random(8)),
                    'test_name' => $testName,
                    'category' => 'Doctor referral',
                    'booking_date' => now()->toDateString(),
                    'status' => LabTestBooking::STATUS_PENDING,
                ]);
            } elseif (! $saved->labBookings()->whereNotIn('status', ['Cancelled', 'cancelled', 'canceled'])->exists()) {
                throw ValidationException::withMessages(['test_name' => 'Order a lab test before completing without a prescription.']);
            }

            if ($complete) {
                $appointment->update(['status' => 'Completed']);
            }
        }, 3);

        $destination = $complete
            ? route('doctor.patient.history', [$consultation->appointment_id, $consultation->patient_id])
            : route('doctor.prescription.create', $consultation);

        return redirect($destination)->with('success', $testName !== null ? 'Lab request sent.' : 'Consultation completed.');
    }
}

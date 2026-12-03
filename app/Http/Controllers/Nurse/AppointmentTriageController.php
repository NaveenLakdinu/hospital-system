<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentTriageController extends Controller
{
    /**
     * Validate and process nurse triage approval for patient appointment.
     */
    public function approve(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'blood_pressure' => ['required', 'string', 'max:20'],
            'temperature'    => ['required', 'string', 'max:20'],
            'weight'         => ['nullable', 'string', 'max:20'],
            'pulse_rate'     => ['nullable', 'string', 'max:20'],
            'nurse_notes'    => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = Appointment::whereKey($appointment->id)
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->whereNull('nurse_approved_at')
            ->whereNull('consultation_started_at')
            ->update([
            'blood_pressure'    => $validated['blood_pressure'],
            'temperature'       => $validated['temperature'],
            'weight'            => $validated['weight'] ?? null,
            'pulse_rate'        => $validated['pulse_rate'] ?? null,
            'nurse_notes'       => $validated['nurse_notes'] ?? null,
            'status'            => 'Confirmed',
            'nurse_approved_at' => now(),
            'approved_by'       => auth()->id(),
        ]);

        if (! $updated) {
            return back()->withErrors(['appointment' => 'This appointment is no longer awaiting check-in.']);
        }

        $patientName = $appointment->patient?->name ?? 'Patient';

        return back()->with('success', "Appointment for {$patientName} (Token #{$appointment->token_number}) checked in and forwarded to doctor successfully.");
    }

    /**
     * Update recorded vital signs on an already-checked-in appointment.
     */
    public function updateVitals(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'blood_pressure' => ['required', 'string', 'max:20'],
            'temperature'    => ['required', 'string', 'max:20'],
            'weight'         => ['nullable', 'string', 'max:20'],
            'pulse_rate'     => ['nullable', 'string', 'max:20'],
            'nurse_notes'    => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = Appointment::whereKey($appointment->id)
            ->where('status', 'Confirmed')
            ->whereNotNull('nurse_approved_at')
            ->whereNull('consultation_started_at')
            ->update([
            'blood_pressure' => $validated['blood_pressure'],
            'temperature'    => $validated['temperature'],
            'weight'         => $validated['weight'] ?? null,
            'pulse_rate'     => $validated['pulse_rate'] ?? null,
            'nurse_notes'    => $validated['nurse_notes'] ?? null,
        ]);

        if (! $updated) {
            return back()->withErrors(['appointment' => 'These vital signs can no longer be edited.']);
        }

        $patientName = $appointment->patient?->name ?? 'Patient';

        return back()->with('success', "Vital signs for {$patientName} updated successfully.");
    }
}

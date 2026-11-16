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

        return back();
    }
}

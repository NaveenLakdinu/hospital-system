<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class ConsultationController extends Controller
{
   public function show($appointmentId)
{
    $doctor = Auth::user()->doctor;

    if (!$doctor) {
        abort(403, 'Doctor profile not found.');
    }

    /*
    |--------------------------------------------------------------------------
    | Load Appointment First
    |--------------------------------------------------------------------------
    */

    $appointment = Appointment::with([
        'patient',
        'vitalSign.nurse',
        'prescription'
    ])
        ->where('doctor_id', $doctor->id)
        ->where('id', $appointmentId)
        ->firstOrFail();


    /*
    |--------------------------------------------------------------------------
    | Mark Consultation As Started
    |--------------------------------------------------------------------------
    |
    | Once the doctor opens the consultation,
    | nurse-side vital editing becomes locked.
    |
    */

    DB::transaction(function () use ($appointment) {
        $locked = Appointment::lockForUpdate()->findOrFail($appointment->id);
        abort_unless($locked->canStartConsultation(), 403);

        if (! $locked->consultation_started_at) {
            $locked->update(['consultation_started_at' => now()]);
        }
    });

    $appointment->refresh();


    /*
    |--------------------------------------------------------------------------
    | Show Consultation Page
    |--------------------------------------------------------------------------
    */

    return view(
        'doctor.consultations.show',
        compact('appointment')
    );
}


    public function store(Request $request, $appointmentId)
    {
        $request->validate([
            'diagnosis' => 'required|string',
            'consultation_notes' => 'nullable|string',
        ]);

        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Doctor profile not found.');
        }

        $consultation = DB::transaction(function () use ($request, $doctor, $appointmentId) {
            $appointment = Appointment::where('doctor_id', $doctor->id)
                ->lockForUpdate()
                ->findOrFail($appointmentId);
            abort_unless($appointment->canStartConsultation(), 403);

            if (! $appointment->consultation_started_at) {
                $appointment->update(['consultation_started_at' => now()]);
            }

            return Consultation::updateOrCreate(
                ['appointment_id' => $appointment->id, 'doctor_id' => $doctor->id],
                [
                    'patient_id' => $appointment->patient_id,
                    'diagnosis' => $request->diagnosis,
                    'consultation_notes' => $request->consultation_notes,
                ],
            );
        });

        return redirect()
            ->route(
                'doctor.prescription.create',
                $consultation->id
            )
            ->with(
                'success',
                'Consultation saved successfully.'
            );
    }


    public function history($appointmentId, $patientId)
{
    $doctor = Auth::user()->doctor;

    if (!$doctor) {
        abort(403, 'Doctor profile not found.');
    }

    $currentAppointment = Appointment::where('doctor_id', $doctor->id)
        ->where('patient_id', $patientId)
        ->findOrFail($appointmentId);

    $patient = User::where('role', 'patient')
        ->findOrFail($patientId);

    $consultations = Consultation::with([
        'appointment',
        'prescription.items',
        'labBookings' => fn ($bookings) => $bookings->whereHas('consultation', fn ($consultation) => $consultation->where('doctor_id', $doctor->id))
    ])
        ->where('patient_id', $patientId)
        ->orderByDesc('created_at')
        ->get();

    return view(
        'doctor.patients.history',
        compact(
            'patient',
            'consultations',
            'currentAppointment'
        )
    );
}
}
<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;

class PrescriptionController extends Controller
{
    /**
     * Show prescription creation page.
     */
    public function create($consultationId)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Doctor profile not found.');
        }

        $consultation = Consultation::with([
            'appointment.patient',
            'labBookings'
        ])
            ->where('doctor_id', $doctor->id)
            ->findOrFail($consultationId);

        if ($consultation->appointment?->status === 'Completed' && $consultation->labBookings->isNotEmpty() && ! $consultation->prescription) {
            return redirect()->route('doctor.patient.history', [$consultation->appointment_id, $consultation->patient_id]);
        }

        $inventoryNames = Medicine::query()->distinct()->orderBy('name')->pluck('name');

        return view('doctor.prescriptions.create', compact('consultation', 'inventoryNames'));
    }

    /**
     * Save prescription.
     */
    public function store(Request $request, $consultationId)
    {
        $validated = $request->validate([
            'medicine_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'instructions' => 'nullable|string|max:10000',
            'quantity' => 'nullable|integer|min:1|max:2147483647',
        ]);

        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Doctor profile not found.');
        }

        $consultation = Consultation::where(
            'doctor_id',
            $doctor->id
        )->findOrFail($consultationId);

        $prescription = DB::transaction(function () use ($validated, $consultation, $doctor) {
            $appointment = Appointment::where('doctor_id', $doctor->id)
                ->lockForUpdate()
                ->findOrFail($consultation->appointment_id);
            $consultation = Consultation::where('appointment_id', $appointment->id)
                ->where('doctor_id', $doctor->id)
                ->where('patient_id', $appointment->patient_id)
                ->findOrFail($consultation->id);
            $existing = $appointment->prescription()->first();

            if ($existing) {
                return $existing;
            }

            abort_unless($appointment->canStartConsultation(), 403);

            $prescription = Prescription::create([
                'appointment_id' => $consultation->appointment_id,
                'consultation_id' => $consultation->id,
                'doctor_id' => $doctor->id,
                'patient_id' => $appointment->patient_id,
                'instructions' => $validated['instructions'] ?? null,
            ]);

            $prescription->items()->create($validated);
            $appointment->update(['status' => 'Completed']);

            return $prescription;
        }, 3);

        return redirect()
            ->route(
                'doctor.prescription.summary',
                $prescription->id
            )
            ->with(
                'success',
                'Prescription saved successfully.'
            );
    }

    /**
     * Show saved prescription summary.
     */
    public function summary($prescriptionId)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Doctor profile not found.');
        }

        $prescription = Prescription::with([
            'patient',
            'doctor.user',
            'appointment',
            'consultation',
            'items'
        ])
            ->where('doctor_id', $doctor->id)
            ->findOrFail($prescriptionId);

        return view(
            'doctor.prescriptions.summary',
            compact('prescription')
        );
    }

    public function destroy($appointmentId)
    {
        $doctor = Auth::user()->doctor;
        abort_unless($doctor, 403, 'Doctor profile not found.');

        $deleted = DB::transaction(function () use ($appointmentId, $doctor) {
            $appointment = Appointment::where('doctor_id', $doctor->id)
                ->lockForUpdate()
                ->findOrFail($appointmentId);

            if (Consultation::where('appointment_id', $appointment->id)->whereHas('labBookings')->exists()) {
                return false;
            }

            $prescriptions = Prescription::where(function ($query) use ($appointment) {
                $query->where('appointment_id', $appointment->id)
                    ->orWhereHas('consultation', fn ($consultation) => $consultation->where('appointment_id', $appointment->id));
            })->orderBy('id')->lockForUpdate()->get();

            if ($prescriptions->contains(fn (Prescription $prescription) => $prescription->isDispensed())) {
                return false;
            }

            foreach ($prescriptions as $prescription) {
                $prescription->delete();
            }

            Consultation::where('appointment_id', $appointment->id)->delete();

            $appointment->update([
                'status' => 'waiting',
                'consultation_started_at' => null,
            ]);

            return true;
        }, 3);

        return redirect()->route('doctor.dashboard')->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Consultation and prescription deleted successfully.' : 'This consultation has a dispensed prescription or lab request and must remain in the patient history.',
        );
    }
}

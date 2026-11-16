<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\ClinicSetting;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NurseTriageFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_appointment_starts_as_pending_nurse_check_in(): void
    {
        ClinicSetting::setValue('allow_online_booking', '1', 'rules');

        $patient = User::factory()->create(['role' => 'patient']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'Cardiology',
            'license_number'   => 'SLMC-99999',
            'qualification'    => 'MBBS, MD',
            'consultation_fee' => 1500.00,
            'room_number'      => 'Room 01',
        ]);

        $doctor->schedules()->create([
            'day_of_week'  => 'Monday',
            'start_time'   => '09:00:00',
            'end_time'     => '12:00:00',
            'max_patients' => 20,
            'is_active'    => true,
        ]);

        $nextMonday = now()->next(Carbon::MONDAY)->toDateString();

        $response = $this->actingAs($patient)->post(route('appointments.store', $doctor), [
            'appointment_date' => $nextMonday,
            'reason_for_visit' => 'Chest Discomfort Checkup',
        ]);

        $response->assertRedirect(route('appointments.index'));
        $response->assertSessionHas('success');

        $appointment = Appointment::where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->first();

        $this->assertNotNull($appointment);
        $this->assertEquals('Pending', $appointment->status);
        $this->assertNull($appointment->nurse_approved_at);
        $this->assertNull($appointment->approved_by);
        $this->assertFalse($appointment->isNurseApproved());
    }
}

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

    public function test_nurse_can_record_vitals_and_approve_appointment(): void
    {
        $nurse = User::factory()->create(['role' => 'nurse']);
        $patient = User::factory()->create(['role' => 'patient']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'Cardiology',
            'license_number'   => 'SLMC-99998',
            'qualification'    => 'MBBS, MD',
            'consultation_fee' => 1500.00,
            'room_number'      => 'Room 01',
        ]);

        $appointment = Appointment::create([
            'appointment_number' => 'APT-TRIAGE-001',
            'patient_id'         => $patient->id,
            'doctor_id'          => $doctor->id,
            'appointment_date'   => now()->toDateString(),
            'appointment_time'   => '10:00:00',
            'token_number'       => 5,
            'reason_for_visit'   => 'Routine Checkup',
            'status'             => 'Pending',
        ]);

        $this->assertFalse($appointment->isNurseApproved());

        $response = $this->actingAs($nurse)
            ->from(route('nurse.profile'))
            ->post(route('nurse.appointments.approve', $appointment), [
                'blood_pressure' => '120/80',
                'temperature'    => '36.6 °C',
                'weight'         => '70 kg',
                'pulse_rate'     => '72 bpm',
                'nurse_notes'    => 'Patient alert, vitals normal, ready for doctor consultation.',
            ]);

        $response->assertRedirect(route('nurse.profile'));
        $response->assertSessionHas('success');

        $appointment->refresh();

        $this->assertEquals('Confirmed', $appointment->status);
        $this->assertNotNull($appointment->nurse_approved_at);
        $this->assertEquals($nurse->id, $appointment->approved_by);
        $this->assertEquals('120/80', $appointment->blood_pressure);
        $this->assertEquals('36.6 °C', $appointment->temperature);
        $this->assertEquals('70 kg', $appointment->weight);
        $this->assertEquals('72 bpm', $appointment->pulse_rate);
        $this->assertEquals('Patient alert, vitals normal, ready for doctor consultation.', $appointment->nurse_notes);
        $this->assertTrue($appointment->isNurseApproved());
    }

    public function test_non_nurses_are_forbidden_from_approving_triage(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'Cardiology',
            'license_number'   => 'SLMC-99997',
            'qualification'    => 'MBBS',
            'consultation_fee' => 1200.00,
        ]);

        $appointment = Appointment::create([
            'appointment_number' => 'APT-AUTH-001',
            'patient_id'         => $patient->id,
            'doctor_id'          => $doctor->id,
            'appointment_date'   => now()->toDateString(),
            'appointment_time'   => '11:00:00',
            'token_number'       => 12,
            'reason_for_visit'   => 'Consultation',
            'status'             => 'Pending',
        ]);

        // Patient attempting triage approval
        $this->actingAs($patient)
            ->post(route('nurse.appointments.approve', $appointment), [
                'blood_pressure' => '120/80',
                'temperature'    => '37.0 °C',
            ])
            ->assertStatus(403);

        // Doctor attempting triage approval
        $this->actingAs($doctorUser)
            ->post(route('nurse.appointments.approve', $appointment), [
                'blood_pressure' => '120/80',
                'temperature'    => '37.0 °C',
            ])
            ->assertStatus(403);
    }

    public function test_doctor_dashboard_displays_nurse_vitals_once_approved(): void
    {
        $nurse = User::factory()->create(['role' => 'nurse', 'name' => 'Nurse Joy']);
        $patient = User::factory()->create(['role' => 'patient', 'name' => 'John Patient']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'Pediatrics',
            'license_number'   => 'SLMC-99996',
            'qualification'    => 'MBBS, DCH',
            'consultation_fee' => 1500.00,
        ]);

        $appointment = Appointment::create([
            'appointment_number' => 'APT-DOC-001',
            'patient_id'         => $patient->id,
            'doctor_id'          => $doctor->id,
            'appointment_date'   => now()->toDateString(),
            'appointment_time'   => '09:30:00',
            'token_number'       => 1,
            'reason_for_visit'   => 'Fever evaluation',
            'status'             => 'Confirmed',
            'blood_pressure'     => '118/78',
            'temperature'        => '38.2 °C',
            'weight'             => '45 kg',
            'pulse_rate'         => '88 bpm',
            'nurse_notes'        => 'Mild dehydration noticed',
            'nurse_approved_at'  => now(),
            'approved_by'        => $nurse->id,
        ]);

        $response = $this->actingAs($doctorUser)->get(route('doctor.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Active · Nurse Checked');
        $response->assertSee('118/78');
        $response->assertSee('38.2 °C');
        $response->assertSee('88 bpm');
        $response->assertSee('Nurse Joy');
        $response->assertSee('Start Consultation');
    }
}

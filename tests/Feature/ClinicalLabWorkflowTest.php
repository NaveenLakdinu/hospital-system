<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\LabTestBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicalLabWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_booked_patient_can_be_triaged_and_receive_a_doctor_ordered_result(): void
    {
        $patient = User::factory()->create();
        $doctor = $this->doctor();
        $otherDoctor = $this->doctor();
        $nurse = User::factory()->create(['role' => 'nurse']);

        $doctor->schedules()->create([
            'day_of_week' => now()->format('l'), 'start_time' => '08:00', 'end_time' => '12:00', 'max_patients' => 3,
        ]);

        $this->actingAs($patient)->post(route('appointments.store', $doctor), ['appointment_date' => now()->toDateString()])
            ->assertRedirect(route('appointments.index'));
        $appointment = Appointment::sole();
        $this->assertSame(1, $appointment->token_number);

        $vitals = ['temperature' => 36.8, 'systolic_bp' => 120, 'diastolic_bp' => 80, 'pulse' => 72, 'weight' => 70];
        $this->actingAs($nurse)->post(route('nurse.vitals.store', $appointment), $vitals)
            ->assertRedirect(route('nurse.vitals.summary', $appointment));
        $this->post(route('nurse.vitals.store', $appointment), $vitals)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('vital_signs', 1);
        $this->assertSame('waiting', $appointment->refresh()->status);
        $this->actingAs($patient)->patch(route('appointments.cancel', $appointment))->assertSessionHasErrors('appointment');

        $this->actingAs($doctor->user)->get(route('doctor.dashboard'))
            ->assertSee(route('doctor.consultation.show', $appointment));
        $this->get(route('doctor.consultation.show', $appointment))->assertOk();
        $history = route('doctor.patient.history', [$appointment, $patient]);
        $this->get($history)->assertOk();
        $this->post(route('doctor.consultation.store', $appointment), ['diagnosis' => 'Synthetic diagnosis'])
            ->assertSessionHasNoErrors();
        $consultation = Consultation::sole();
        $request = route('doctor.lab-requests.store', $consultation);
        $this->actingAs($otherDoctor->user)->post($request, ['test_name' => 'Synthetic assay'])->assertNotFound();
        $this->actingAs($patient)->post($request, ['test_name' => 'Synthetic assay'])->assertForbidden();

        $form = route('doctor.prescription.create', $consultation);
        $this->actingAs($doctor->user)->get($form)->assertOk()->assertSee($request);
        $this->from($form)->post($request, ['test_name' => 'Synthetic assay'])->assertRedirect($form);
        $this->post($request, ['test_name' => 'Synthetic assay'])->assertSessionHasErrors('test_name');
        $this->post($request, ['complete_consultation' => '1'])->assertRedirect($history);
        $this->assertSame('Completed', $appointment->refresh()->status);
        $this->assertDatabaseCount('prescriptions', 0);
        $this->assertDatabaseCount('lab_test_bookings', 1);
        $booking = LabTestBooking::sole();
        $this->assertSame($patient->id, $booking->user_id);
        $this->assertSame($consultation->id, $booking->consultation_id);

        $this->actingAs($nurse)->get(route('nurse.lab-bookings.index'))->assertSee($booking->reference_no);
        $update = route('nurse.lab-bookings.update-status', $booking);
        $this->patch($update, ['status' => 'Completed', 'result' => 'Too early'])->assertSessionHasErrors('status');
        $this->patch($update, ['status' => 'Sample Collected', 'staff_notes' => 'Internal sample note'])->assertSessionHas('success');
        $this->patch($update, ['status' => 'Pending'])->assertSessionHasErrors('status');
        $this->patch($update, ['status' => 'Completed'])->assertSessionHasErrors('result');

        $this->actingAs($patient)->get(route('lab.my_bookings'))->assertDontSee('Internal sample note');
        $this->patch(route('lab.cancel', $booking))->assertSessionHasErrors('booking');
        $this->actingAs($nurse)->patch($update, ['status' => 'Completed', 'result' => 'Synthetic finalized result'])
            ->assertSessionHas('success');
        $this->patch($update, ['status' => 'Pending'])->assertSessionHasErrors('status');
        $this->patch($update, ['status' => 'Completed', 'result' => 'Replacement result'])->assertSessionHasErrors('result');

        $this->actingAs($doctor->user)->get($history)->assertSee('Synthetic finalized result')->assertDontSee('Internal sample note');
        $this->actingAs($patient)->get(route('lab.my_bookings'))->assertSee('Synthetic finalized result');
        $this->actingAs(User::factory()->create())->get(route('lab.my_bookings'))->assertDontSee('Synthetic finalized result');

        $otherAppointment = $otherDoctor->appointments()->create([
            'appointment_number' => 'OTHER-CLINICAL-QA', 'patient_id' => $patient->id,
            'appointment_date' => now()->toDateString(), 'appointment_time' => '10:00', 'token_number' => 1,
        ]);
        $this->actingAs($otherDoctor->user)->get(route('doctor.patient.history', [$otherAppointment, $patient]))
            ->assertOk()->assertDontSee('Synthetic finalized result');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->patch(route('admin.appointments.updateStatus', $appointment), ['status' => 'Confirmed'])
            ->assertSessionHasErrors('status');
        $this->delete(route('admin.lab-bookings.destroy', $booking))->assertSessionHasErrors('status');
        $this->assertModelExists($booking);
    }

    public function test_admin_cannot_reopen_cancelled_appointment_and_surgery_links_to_specialists(): void
    {
        $doctor = $this->doctor();
        $patient = User::factory()->create();
        $appointment = $doctor->appointments()->create([
            'appointment_number' => 'CANCELLED-QA', 'patient_id' => $patient->id, 'appointment_date' => now()->toDateString(),
            'appointment_time' => '08:00', 'token_number' => 1, 'status' => 'Cancelled',
        ]);
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->patch(route('admin.appointments.updateStatus', $appointment), ['status' => 'Confirmed'])
            ->assertSessionHasErrors('status');

        $this->actingAs($doctor->user)->get(route('doctor.consultation.show', $appointment))->assertForbidden();
        $this->actingAs($patient)->get(route('services.surgeries'))->assertOk()
            ->assertSee(route('doctors.index'))->assertDontSee('Book Surgery');
    }

    private function doctor(): Doctor
    {
        return User::factory()->create(['role' => 'doctor'])->doctor()->create([
            'specialization' => 'General Medicine', 'license_number' => fake()->unique()->numerify('CLINICAL-#####'),
            'qualification' => 'MBBS', 'consultation_fee' => 10,
        ]);
    }
}

<?php

namespace Tests\Feature\Nurse;

use App\Models\LabTestBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NurseLabBookingTest extends TestCase
{
    use RefreshDatabase;

    private User $nurse;
    private User $patient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->nurse = User::factory()->create([
            'role' => 'nurse',
            'name' => 'Nurse Kamal',
            'email' => 'kamal.nurse@familycare.lk',
        ]);

        $this->patient = User::factory()->create([
            'role' => 'patient',
            'name' => 'Kamala Silva',
            'email' => 'kamala.silva@familycare.lk',
        ]);
    }

    public function test_nurse_can_view_lab_bookings_index(): void
    {
        LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-NURSE-101',
            'test_name' => 'Serum Electrolytes',
            'category' => 'Biochemistry',
            'booking_date' => now()->toDateString(),
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->nurse)->get('/nurse/lab-bookings');

        $response->assertStatus(200);
        $response->assertSee('Nurse Lab Station');
        $response->assertSee('LAB-NURSE-101');
        $response->assertSee('Serum Electrolytes');
        $response->assertSee('Kamala Silva');
    }

    public function test_unauthorized_role_cannot_access_nurse_lab_bookings(): void
    {
        $response = $this->actingAs($this->patient)->get('/nurse/lab-bookings');

        $response->assertStatus(403);
    }

    public function test_nurse_can_update_booking_status_transitions_and_notes(): void
    {
        $booking = LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-FLOW-202',
            'test_name' => 'Blood Glucose (RBS)',
            'category' => 'Endocrinology',
            'booking_date' => now()->toDateString(),
            'status' => 'Pending',
        ]);

        // 1. Pending -> Sample Collected
        $sampleResponse = $this->actingAs($this->nurse)->patch("/nurse/lab-bookings/{$booking->id}/status", [
            'status' => 'Sample Collected',
            'staff_notes' => 'Venous sample drawn into grey fluorinated tube at 09:15 AM.',
        ]);

        $sampleResponse->assertSessionHas('success');
        $booking->refresh();
        $this->assertEquals(LabTestBooking::STATUS_SAMPLE_COLLECTED, $booking->status);
        $this->assertEquals('Venous sample drawn into grey fluorinated tube at 09:15 AM.', $booking->staff_notes);
        $this->assertNull($booking->completed_at);

        // 2. Sample Collected -> Completed
        $completeResponse = $this->actingAs($this->nurse)->patch("/nurse/lab-bookings/{$booking->id}/status", [
            'status' => 'Completed',
            'staff_notes' => 'RBS: 112 mg/dL. Normal post-prandial level.',
        ]);

        $completeResponse->assertSessionHas('success');
        $booking->refresh();
        $this->assertEquals(LabTestBooking::STATUS_COMPLETED, $booking->status);
        $this->assertNotNull($booking->completed_at);
        $this->assertEquals('RBS: 112 mg/dL. Normal post-prandial level.', $booking->staff_notes);
    }

    public function test_nurse_can_filter_bookings_by_status(): void
    {
        $bookingPending = LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-PEND-303',
            'test_name' => 'Liver Function Test',
            'category' => 'Biochemistry',
            'booking_date' => now()->toDateString(),
            'status' => 'Pending',
        ]);

        $bookingCompleted = LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-COMP-404',
            'test_name' => 'Urine Culture',
            'category' => 'Microbiology',
            'booking_date' => now()->toDateString(),
            'status' => 'Completed',
        ]);

        $response = $this->actingAs($this->nurse)->get('/nurse/lab-bookings?status=Pending');

        $response->assertStatus(200);
        $response->assertSee('LAB-PEND-303');
        $response->assertDontSee('LAB-COMP-404');
    }
}

<?php

namespace Tests\Feature\Admin;

use App\Models\LabTestBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabBookingManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $patient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->patient = User::factory()->create([
            'role' => 'patient',
            'name' => 'John Doe',
            'email' => 'john.doe@familycare.lk',
        ]);
    }

    public function test_admin_can_view_lab_bookings_index(): void
    {
        LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-TEST-101',
            'test_name' => 'Full Blood Count',
            'category' => 'Hematology',
            'booking_date' => now()->toDateString(),
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/lab-bookings');

        $response->assertStatus(200);
        $response->assertSee('Lab Test Bookings Management');
        $response->assertSee('LAB-TEST-101');
        $response->assertSee('Full Blood Count');
        $response->assertSee('John Doe');
    }

    public function test_non_admin_cannot_access_admin_lab_bookings(): void
    {
        $response = $this->actingAs($this->patient)->get('/admin/lab-bookings');

        $response->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/lab-bookings');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_search_and_filter_lab_bookings(): void
    {
        $otherPatient = User::factory()->create([
            'role' => 'patient',
            'name' => 'Jane Smith',
            'email' => 'jane.smith@familycare.lk',
        ]);

        $booking1 = LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-SEARCH-AAA',
            'test_name' => 'Lipid Profile',
            'category' => 'Biochemistry',
            'booking_date' => '2026-11-25',
            'status' => 'Pending',
        ]);

        $booking2 = LabTestBooking::create([
            'user_id' => $otherPatient->id,
            'reference_no' => 'LAB-SEARCH-BBB',
            'test_name' => 'Thyroid Panel',
            'category' => 'Endocrinology',
            'booking_date' => '2026-11-30',
            'status' => 'Completed',
        ]);

        // Search by test name
        $searchResponse = $this->actingAs($this->admin)->get('/admin/lab-bookings?search=Lipid');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('LAB-SEARCH-AAA');
        $searchResponse->assertDontSee('LAB-SEARCH-BBB');

        // Filter by status
        $statusResponse = $this->actingAs($this->admin)->get('/admin/lab-bookings?status=Completed');
        $statusResponse->assertStatus(200);
        $statusResponse->assertSee('LAB-SEARCH-BBB');
        $statusResponse->assertDontSee('LAB-SEARCH-AAA');

        // Filter by date
        $dateResponse = $this->actingAs($this->admin)->get('/admin/lab-bookings?date=2026-11-30');
        $dateResponse->assertStatus(200);
        $dateResponse->assertSee('LAB-SEARCH-BBB');
        $dateResponse->assertDontSee('LAB-SEARCH-AAA');
    }

    public function test_admin_can_update_booking_status_and_staff_notes(): void
    {
        $booking = LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-STATUS-101',
            'test_name' => 'Fasting Blood Sugar',
            'category' => 'Biochemistry',
            'booking_date' => now()->toDateString(),
            'status' => 'Pending',
        ]);

        $this->assertNull($booking->completed_at);
        $this->assertNull($booking->staff_notes);

        $response = $this->actingAs($this->admin)->patch("/admin/lab-bookings/{$booking->id}/status", [
            'status' => 'Completed',
            'staff_notes' => 'Patient glucose level within normal fasting range: 88 mg/dL.',
        ]);

        $response->assertSessionHas('success');

        $booking->refresh();
        $this->assertEquals(LabTestBooking::STATUS_COMPLETED, $booking->status);
        $this->assertNotNull($booking->completed_at);
        $this->assertEquals('Patient glucose level within normal fasting range: 88 mg/dL.', $booking->staff_notes);
    }

    public function test_admin_can_delete_lab_booking(): void
    {
        $booking = LabTestBooking::create([
            'user_id' => $this->patient->id,
            'reference_no' => 'LAB-DEL-101',
            'test_name' => 'Urine Full Report',
            'category' => 'Urinalysis',
            'booking_date' => now()->toDateString(),
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/lab-bookings/{$booking->id}");

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('lab_test_bookings', ['id' => $booking->id]);
    }
}

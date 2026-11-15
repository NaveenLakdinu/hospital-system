<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_clinic_settings_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.settings.index'));

        $response->assertOk();
        $response->assertSeeText('Clinic Settings & Configuration');
    }

    public function test_guests_are_redirected_from_clinic_settings(): void
    {
        $response = $this->get(route('admin.settings.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_users_receive_forbidden_on_clinic_settings(): void
    {
        $roles = ['doctor', 'nurse', 'pharmacist', 'patient'];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->actingAs($user)->get(route('admin.settings.index'));
            $response->assertForbidden();
        }
    }

    public function test_admin_can_update_general_clinic_info(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.settings.general'), [
            'clinic_name'              => 'Family Care Health Center Yapahuwa',
            'clinic_address'           => 'Station Road, Yapahuwa',
            'clinic_phone'             => '+94 37 999 8888',
            'clinic_email'             => 'admin@familycare.lk',
            'opening_time'             => '07:30',
            'closing_time'             => '21:30',
            'default_consultation_fee' => 1750.00,
            'max_tokens_per_session'   => 30,
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'general']));
        $response->assertSessionHas('success');

        $this->assertSame('Family Care Health Center Yapahuwa', \App\Models\ClinicSetting::getValue('clinic_name'));
        $this->assertSame('1750', \App\Models\ClinicSetting::getValue('default_consultation_fee'));
        $this->assertSame('30', \App\Models\ClinicSetting::getValue('max_tokens_per_session'));
    }

    public function test_admin_can_update_system_rules_and_toggles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.settings.rules'), [
            'advance_booking_days'       => 14,
            'allow_online_booking'       => 1,
            'allow_patient_registration' => 0,
            'allow_ai_chatbot'           => 1,
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'rules']));
        $response->assertSessionHas('success');

        $this->assertSame('14', \App\Models\ClinicSetting::getValue('advance_booking_days'));
        $this->assertSame('1', \App\Models\ClinicSetting::getValue('allow_online_booking'));
        $this->assertSame('0', \App\Models\ClinicSetting::getValue('allow_patient_registration'));
        $this->assertSame('1', \App\Models\ClinicSetting::getValue('allow_ai_chatbot'));
    }

    public function test_admin_can_update_announcement_notice(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.settings.announcement'), [
            'announcement_enabled' => 1,
            'announcement_message' => 'Poya Day clinic hours: 8:00 AM - 1:00 PM.',
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'rules']));
        $response->assertSessionHas('success');

        $this->assertSame('1', \App\Models\ClinicSetting::getValue('announcement_enabled'));
        $this->assertSame('Poya Day clinic hours: 8:00 AM - 1:00 PM.', \App\Models\ClinicSetting::getValue('announcement_message'));
    }

    public function test_admin_can_create_specialty(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.specialties.store'), [
            'name'        => 'Neurologist',
            'description' => 'Diagnosis and treatment of nervous system disorders.',
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'specialties']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('specialties', [
            'name'      => 'Neurologist',
            'slug'      => 'neurologist',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_toggle_specialty_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $specialty = \App\Models\Specialty::create([
            'name'      => 'Orthopedic Surgeon',
            'slug'      => 'orthopedic-surgeon',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.specialties.toggle', $specialty));

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'specialties']));
        $this->assertFalse($specialty->fresh()->is_active);
    }

    public function test_admin_can_update_specialty(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $specialty = \App\Models\Specialty::create([
            'name'        => 'ENT',
            'slug'        => 'ent',
            'description' => 'Old description',
            'is_active'   => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.specialties.update', $specialty), [
            'name'        => 'ENT Specialist (Otolaryngology)',
            'description' => 'Ear, nose, and throat clinical specialist.',
            'is_active'   => 1,
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'specialties']));
        $this->assertDatabaseHas('specialties', [
            'id'   => $specialty->id,
            'name' => 'ENT Specialist (Otolaryngology)',
            'slug' => 'ent-specialist-otolaryngology',
        ]);
    }

    public function test_admin_can_delete_specialty(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $specialty = \App\Models\Specialty::create([
            'name'      => 'Temporary Specialty',
            'slug'      => 'temporary-specialty',
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.specialties.destroy', $specialty));

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'specialties']));
        $this->assertModelMissing($specialty);
    }

    public function test_admin_can_create_consultation_room(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'room_number'  => 'Room 05',
            'name'         => 'Physiotherapy & Rehab Room',
            'floor'        => '1st Floor',
            'is_available' => 1,
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'rooms']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('clinic_rooms', [
            'room_number'  => 'Room 05',
            'name'         => 'Physiotherapy & Rehab Room',
            'floor'        => '1st Floor',
            'is_available' => true,
        ]);
    }

    public function test_admin_can_toggle_room_availability(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $room = \App\Models\ClinicRoom::create([
            'room_number'  => 'Room 06',
            'name'         => 'Dental Suite',
            'floor'        => 'Ground Floor',
            'is_available' => true,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.rooms.toggle', $room));

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'rooms']));
        $this->assertFalse($room->fresh()->is_available);
    }

    public function test_admin_can_delete_consultation_room(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $room = \App\Models\ClinicRoom::create([
            'room_number'  => 'Room 99',
            'name'         => 'Temporary Room',
            'floor'        => 'Basement',
            'is_available' => false,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room));

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'rooms']));
        $this->assertModelMissing($room);
    }

    public function test_paused_online_booking_blocks_new_patient_appointments(): void
    {
        \App\Models\ClinicSetting::setValue('allow_online_booking', '0', 'rules');

        $patient = User::factory()->create(['role' => 'patient']);
        $doctorUser = User::factory()->create(['role' => 'doctor', 'name' => 'Dr. Perera']);
        $doctor = \App\Models\Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'Cardiologist',
            'license_number'   => 'SLMC-12345',
            'qualification'    => 'MBBS',
            'consultation_fee' => 2000,
            'room_number'      => 'Room 01',
        ]);

        $doctor->schedules()->create([
            'day_of_week'  => 'Monday',
            'start_time'   => '09:00:00',
            'end_time'     => '12:00:00',
            'max_patients' => 20,
            'is_active'    => true,
        ]);

        $nextMonday = now()->next(\Carbon\Carbon::MONDAY)->toDateString();

        $response = $this->actingAs($patient)->post(route('appointments.store', $doctor), [
            'appointment_date' => $nextMonday,
            'reason_for_visit' => 'Regular Checkup',
        ]);

        $response->assertSessionHasErrors('online_booking');
        $this->assertDatabaseMissing('appointments', [
            'doctor_id'  => $doctor->id,
            'patient_id' => $patient->id,
        ]);
    }

    public function test_disabled_patient_registration_blocks_public_registration(): void
    {
        \App\Models\ClinicSetting::setValue('allow_patient_registration', '0', 'rules');

        $response = $this->get(route('register'));
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');

        $postResponse = $this->post(route('register'), [
            'name'                  => 'John Doe',
            'email'                 => 'john@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $postResponse->assertRedirect(route('login'));
        $this->assertDatabaseMissing('users', ['email' => 'john@example.com']);
    }
}

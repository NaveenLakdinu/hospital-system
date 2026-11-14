<?php

namespace Tests\Feature\Admin;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DoctorOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_doctor_onboarding_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.doctors.create'));

        $response->assertStatus(200);
        $response->assertSee('Onboard New Medical Officer');
    }

    public function test_admin_can_onboard_new_doctor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $doctorData = [
            'name'             => 'Dr. Samantha Perera',
            'email'            => 'samantha.perera@familycare.lk',
            'password'         => 'DoctorPass123!',
            'specialization'   => 'Cardiologist',
            'license_number'   => 'SLMC-99882',
            'qualification'    => 'MBBS, MD Cardiology',
            'consultation_fee' => 3000.00,
            'room_number'      => 'Room 12',
            'bio'              => 'Expert cardiologist with 10 years experience.',
        ];

        $response = $this->actingAs($admin)->post(route('admin.doctors.store'), $doctorData);

        $response->assertRedirect(route('admin.doctors.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name'  => 'Dr. Samantha Perera',
            'email' => 'samantha.perera@familycare.lk',
            'role'  => 'doctor',
        ]);

        $user = User::where('email', 'samantha.perera@familycare.lk')->first();
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('DoctorPass123!', $user->password));

        $this->assertDatabaseHas('doctors', [
            'user_id'        => $user->id,
            'specialization' => 'Cardiologist',
            'license_number' => 'SLMC-99882',
        ]);
    }

    public function test_newly_onboarded_doctor_redirects_to_doctor_dashboard_on_login(): void
    {
        $doctorUser = User::factory()->create([
            'email'             => 'kasun.doc@familycare.lk',
            'password'          => Hash::make('DoctorPass123!'),
            'role'              => 'doctor',
            'email_verified_at' => now(),
        ]);

        Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'Cardiologist',
            'license_number'   => 'SLMC-99881',
            'qualification'    => 'MBBS',
            'consultation_fee' => 2000.00,
        ]);

        $response = $this->post(route('login'), [
            'email'    => 'kasun.doc@familycare.lk',
            'password' => 'DoctorPass123!',
        ]);

        $this->assertAuthenticatedAs($doctorUser);
        $response->assertRedirect(route('doctor.dashboard'));
    }

    public function test_admin_can_update_doctor_profile_and_reset_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $doctorUser = User::factory()->create([
            'name'     => 'Dr. Old Name',
            'email'    => 'old.doc@familycare.lk',
            'password' => Hash::make('OldPass123!'),
            'role'     => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'General Medicine',
            'license_number'   => 'SLMC-11111',
            'qualification'    => 'MBBS',
            'consultation_fee' => 1500.00,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.doctors.update', $doctor->id), [
            'name'             => 'Dr. Updated Name',
            'email'            => 'updated.doc@familycare.lk',
            'password'         => 'NewDoctorPass456!',
            'specialization'   => 'Neurologist',
            'license_number'   => 'SLMC-11111',
            'qualification'    => 'MBBS, MD',
            'consultation_fee' => 2500.00,
            'room_number'      => 'Room 05',
        ]);

        $response->assertRedirect(route('admin.doctors.index'));

        $doctorUser->refresh();
        $this->assertEquals('Dr. Updated Name', $doctorUser->name);
        $this->assertEquals('updated.doc@familycare.lk', $doctorUser->email);
        $this->assertTrue(Hash::check('NewDoctorPass456!', $doctorUser->password));

        $doctor->refresh();
        $this->assertEquals('Neurologist', $doctor->specialization);
    }
}

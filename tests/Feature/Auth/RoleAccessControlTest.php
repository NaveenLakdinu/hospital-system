<?php

namespace Tests\Feature\Auth;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_guest_cannot_access_protected_portals(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('doctor.dashboard'))->assertRedirect(route('login'));
        $this->get(route('nurse.dashboard'))->assertRedirect(route('login'));
        $this->get(route('pharmacist.dashboard'))->assertRedirect(route('login'));
    }

    public function test_patient_is_forbidden_from_admin_portal(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_doctor_is_forbidden_from_admin_portal(): void
    {
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'General',
            'license_number'   => 'SLMC-12345',
            'qualification'    => 'MBBS',
            'consultation_fee' => 1000.00,
        ]);

        $response = $this->actingAs($doctorUser)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_pharmacist_is_forbidden_from_doctor_portal(): void
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);

        $response = $this->actingAs($pharmacist)->get(route('doctor.dashboard'));

        $response->assertStatus(403);
    }

    public function test_patient_is_forbidden_from_pharmacist_portal(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient)->get(route('pharmacist.dashboard'));

        $response->assertStatus(403);
    }

    public function test_patient_is_forbidden_from_nurse_portal(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient)->get(route('nurse.dashboard'));

        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
    }

    public function test_doctor_can_access_doctor_dashboard(): void
    {
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        Doctor::create([
            'user_id'          => $doctorUser->id,
            'specialization'   => 'General',
            'license_number'   => 'SLMC-12346',
            'qualification'    => 'MBBS',
            'consultation_fee' => 1000.00,
        ]);

        $response = $this->actingAs($doctorUser)->get(route('doctor.dashboard'));

        $response->assertStatus(200);
    }

    public function test_pharmacist_can_access_pharmacist_dashboard(): void
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);

        $response = $this->actingAs($pharmacist)->get(route('pharmacist.dashboard'));

        $response->assertStatus(200);
    }

    public function test_nurse_can_access_nurse_dashboard(): void
    {
        $nurse = User::factory()->create(['role' => 'nurse']);

        $response = $this->actingAs($nurse)->get(route('nurse.dashboard'));

        $response->assertStatus(200);
    }

    public function test_nurse_is_forbidden_from_admin_portal(): void
    {
        $nurse = User::factory()->create(['role' => 'nurse']);

        $this->actingAs($nurse)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($nurse)->get(route('admin.nurses.index'))->assertStatus(403);
    }

    public function test_patient_is_forbidden_from_nurse_profile(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient)->get(route('nurse.profile'));

        $response->assertStatus(403);
    }

    public function test_newly_onboarded_nurse_redirects_to_nurse_profile_on_login(): void
    {
        $nurse = User::factory()->create([
            'email'             => 'nurse.clinic@familycare.lk',
            'password'          => Hash::make('NurseSecret123!'),
            'role'              => 'nurse',
            'email_verified_at' => now(),
        ]);

        $response = $this->post(route('login'), [
            'email'    => 'nurse.clinic@familycare.lk',
            'password' => 'NurseSecret123!',
        ]);

        $this->assertAuthenticatedAs($nurse);
        $response->assertRedirect(route('nurse.profile'));
    }

    public function test_nurse_can_access_nurse_profile(): void
    {
        $nurse = User::factory()->create(['role' => 'nurse']);

        $response = $this->actingAs($nurse)->get(route('nurse.profile'));

        $response->assertStatus(200);
    }
}

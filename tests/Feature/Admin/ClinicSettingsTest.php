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
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StaffSidebarTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_sidebar_links_to_existing_workflows_and_logout(): void
    {
        $user = User::factory()->create(['role' => 'doctor']);
        $user->doctor()->create([
            'specialization' => 'General Medicine', 'license_number' => 'SIDEBAR-1',
            'qualification' => 'MBBS', 'consultation_fee' => 1000,
        ]);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('doctor.dashboard'));

        $this->assertSidebar($this->get(route('doctor.dashboard')), 'Doctor', 'doctor.dashboard', [
            'doctor.profile', 'doctor.prescribe.create', 'doctor.availability.edit',
        ]);
        foreach ([
            'doctor.profile' => 'My Profile',
            'doctor.profile.edit' => 'My Profile',
            'doctor.prescribe.create' => 'Pharmacy Notes',
            'doctor.availability.edit' => 'Working Hours',
        ] as $destination => $active) {
            $this->get(route($destination))->assertOk()->assertSee('aria-current="page"', false)
                ->assertSeeInOrder(['aria-current="page"', $active], false);
        }

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_nurse_sidebar_links_to_existing_workflows_and_logout(): void
    {
        $user = User::factory()->create(['role' => 'nurse']);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('nurse.profile'));

        $this->assertSidebar($this->get(route('nurse.dashboard')), 'Nurse', 'nurse.dashboard', [
            'nurse.profile', 'nurse.walkins.create', 'nurse.lab-bookings.index',
        ]);
        foreach ([
            'nurse.profile' => 'My Profile &amp; Triage',
            'nurse.walkins.create' => 'Walk-In Registration',
            'nurse.lab-bookings.index' => 'Lab Bookings',
        ] as $destination => $active) {
            $this->get(route($destination))->assertOk()->assertSee('aria-current="page"', false)
                ->assertSeeInOrder(['aria-current="page"', $active], false);
        }

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    private function assertSidebar(TestResponse $response, string $label, string $dashboard, array $destinations): void
    {
        $response->assertOk()
            ->assertSee("aria-label=\"$label navigation\"", false)
            ->assertSee('id="patient-queue"', false)
            ->assertSee(route($dashboard).'#patient-queue')
            ->assertSee('aria-current="page"', false)
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('name="_token"', false);

        foreach ($destinations as $destination) {
            $response->assertSee(route($destination));
        }
    }
}

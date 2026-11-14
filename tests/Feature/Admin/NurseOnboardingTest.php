<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NurseOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_nurse_onboarding_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.nurses.create'));

        $response->assertStatus(200);
        $response->assertSee('Register New Nursing Staff');
    }

    public function test_admin_can_onboard_new_nurse(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $nurseData = [
            'name'     => 'Nilmini Silva',
            'email'    => 'nilmini@familycare.lk',
            'password' => 'NurseSecret123!',
        ];

        $response = $this->actingAs($admin)->post(route('admin.nurses.store'), $nurseData);

        $response->assertRedirect(route('admin.nurses.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name'  => 'Nilmini Silva',
            'email' => 'nilmini@familycare.lk',
            'role'  => 'nurse',
        ]);

        $user = User::where('email', 'nilmini@familycare.lk')->first();
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('NurseSecret123!', $user->password));
    }

    public function test_admin_can_search_nurses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $target = User::factory()->create([
            'name'  => 'Sunila Perera',
            'email' => 'sunila@familycare.lk',
            'role'  => 'nurse',
        ]);

        $other = User::factory()->create([
            'name'  => 'Kamala Fonseka',
            'email' => 'kamala@familycare.lk',
            'role'  => 'nurse',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.nurses.index', ['search' => 'Sunila']));

        $response->assertStatus(200);
        $response->assertSee('Sunila Perera');
        $response->assertDontSee('Kamala Fonseka');
    }
}

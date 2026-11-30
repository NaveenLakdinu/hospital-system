<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PharmacistOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_pharmacist_onboarding_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.pharmacists.create'));

        $response->assertStatus(200);
        $response->assertSee('Register New Pharmacist');
    }

    public function test_admin_can_onboard_new_pharmacist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $pharmacistData = [
            'name'     => 'Kamal Pharmacist',
            'email'    => 'kamal@familycare.lk',
            'password' => 'PharmSecret123!',
        ];

        $response = $this->actingAs($admin)->post(route('admin.pharmacists.store'), $pharmacistData);

        $response->assertRedirect(route('admin.pharmacists.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name'  => 'Kamal Pharmacist',
            'email' => 'kamal@familycare.lk',
            'role'  => 'pharmacist',
        ]);

        $user = User::where('email', 'kamal@familycare.lk')->first();
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('PharmSecret123!', $user->password));
    }

    public function test_newly_onboarded_pharmacist_redirects_to_pharmacist_dashboard_on_login(): void
    {
        $pharmacist = User::factory()->create([
            'email'             => 'pharmacy.staff@familycare.lk',
            'password'          => Hash::make('PharmSecret123!'),
            'role'              => 'pharmacist',
            'email_verified_at' => now(),
        ]);

        $response = $this->post(route('login'), [
            'email'    => 'pharmacy.staff@familycare.lk',
            'password' => 'PharmSecret123!',
        ]);

        $this->assertAuthenticatedAs($pharmacist);
        $response->assertRedirect(route('pharmacist.dashboard'));
    }

    public function test_admin_can_update_pharmacist_and_reset_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $pharmacist = User::factory()->create([
            'name'     => 'Old Pharmacist Name',
            'email'    => 'old.pharm@familycare.lk',
            'password' => Hash::make('OldSecret123!'),
            'role'     => 'pharmacist',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.pharmacists.update', $pharmacist->id), [
            'name'     => 'New Pharmacist Name',
            'email'    => 'new.pharm@familycare.lk',
            'password' => 'NewSecret456!',
        ]);

        $response->assertRedirect(route('admin.pharmacists.index'));

        $pharmacist->refresh();
        $this->assertEquals('New Pharmacist Name', $pharmacist->name);
        $this->assertEquals('new.pharm@familycare.lk', $pharmacist->email);
        $this->assertTrue(Hash::check('NewSecret456!', $pharmacist->password));
    }

    public function test_admin_can_search_pharmacists(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $target = User::factory()->create([
            'name'  => 'Nimal Fernando',
            'email' => 'nimal@familycare.lk',
            'role'  => 'pharmacist',
        ]);

        $other = User::factory()->create([
            'name'  => 'Sunil Perera',
            'email' => 'sunil@familycare.lk',
            'role'  => 'pharmacist',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pharmacists.index', ['search' => 'Nimal']));

        $response->assertStatus(200);
        $response->assertSee('Nimal Fernando');
        $response->assertDontSee('Sunil Perera');
    }
}

<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_profile_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'department' => 'Operations',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.profile.edit'));

        $response->assertStatus(200);
        $response->assertSeeText('Administrator Profile');
        $response->assertSee('Personal & Contact Details', false);
    }

    public function test_guests_are_redirected_from_admin_profile(): void
    {
        $response = $this->get(route('admin.profile.edit'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_users_receive_forbidden_on_admin_profile(): void
    {
        $roles = ['doctor', 'nurse', 'pharmacist', 'patient'];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->actingAs($user)->get(route('admin.profile.edit'));
            $response->assertStatus(403);
        }
    }

    public function test_admin_can_update_profile_details(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Old Name',
            'email' => 'old.admin@familycare.com',
            'phone' => '111111',
            'department' => 'Old Dept',
            'bio' => 'Old Bio',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'name' => 'Updated Admin Name',
            'email' => 'new.admin@familycare.com',
            'phone' => '+94 77 987 6543',
            'department' => 'Executive Office',
            'bio' => 'Updated executive bio statement.',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('status', 'profile_updated');

        $admin->refresh();

        $this->assertSame('Updated Admin Name', $admin->name);
        $this->assertSame('new.admin@familycare.com', $admin->email);
        $this->assertSame('+94 77 987 6543', $admin->phone);
        $this->assertSame('Executive Office', $admin->department);
        $this->assertSame('Updated executive bio statement.', $admin->bio);
    }
}

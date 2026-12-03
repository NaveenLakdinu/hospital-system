<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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

    public function test_admin_profile_email_is_normalized_to_lowercase(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.case@familycare.com',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => 'ADMIN.UPPERCASE@FAMILYCARE.COM',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $admin->refresh();

        $this->assertSame('admin.uppercase@familycare.com', $admin->email);
    }

    public function test_admin_cannot_update_email_to_existing_duplicate(): void
    {
        User::factory()->create(['email' => 'existing.doctor@familycare.com']);

        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'original.admin@familycare.com',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => 'existing.doctor@familycare.com',
        ]);

        $response->assertSessionHasErrors('email');
        $admin->refresh();

        $this->assertSame('original.admin@familycare.com', $admin->email);
    }

    public function test_admin_can_update_profile_keeping_own_email(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'same.admin@familycare.com',
            'name' => 'Original Name',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'name' => 'New Name With Same Email',
            'email' => 'same.admin@familycare.com',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHasNoErrors();
        $admin->refresh();

        $this->assertSame('New Name With Same Email', $admin->name);
        $this->assertSame('same.admin@familycare.com', $admin->email);
    }

    public function test_admin_password_change_succeeds_with_correct_current_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('InitialPass123!'),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password'      => 'InitialPass123!',
            'password'              => 'BrandNewSecurePass456!',
            'password_confirmation' => 'BrandNewSecurePass456!',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('status', 'password_updated');
        $this->assertTrue(Hash::check('BrandNewSecurePass456!', $admin->fresh()->password));
    }

    public function test_admin_password_change_fails_with_wrong_current_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('InitialPass123!'),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password'      => 'IncorrectPassword999!',
            'password'              => 'BrandNewSecurePass456!',
            'password_confirmation' => 'BrandNewSecurePass456!',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('InitialPass123!', $admin->fresh()->password));
    }

    public function test_admin_password_change_fails_when_confirmation_mismatched(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('InitialPass123!'),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password'      => 'InitialPass123!',
            'password'              => 'BrandNewSecurePass456!',
            'password_confirmation' => 'DifferentPassword789!',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('InitialPass123!', $admin->fresh()->password));
    }

    public function test_admin_can_upload_profile_avatar(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('admin_photo.png', $pngContent);

        $response = $this->actingAs($admin)->post(route('admin.profile.avatar'), [
            'avatar' => $file,
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('status', 'avatar_updated');

        $admin->refresh();
        $this->assertNotNull($admin->avatar);
        Storage::disk('public')->assertExists($admin->avatar);
        $this->assertNotNull($admin->avatarUrl());
        $this->assertStringContainsString($admin->avatar, $admin->avatarUrl());
    }

    public function test_admin_can_remove_profile_avatar(): void
    {
        Storage::fake('public');

        $avatarPath = 'avatars/stored_admin.jpg';
        Storage::disk('public')->put($avatarPath, 'sample_image_data');

        $admin = User::factory()->create([
            'role'   => 'admin',
            'avatar' => $avatarPath,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.profile.avatar.destroy'));

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('status', 'avatar_removed');

        $admin->refresh();
        $this->assertNull($admin->avatar);
        $this->assertNull($admin->avatarUrl());
        Storage::disk('public')->assertMissing($avatarPath);
    }

    public function test_admin_avatar_upload_validates_image_file_type(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)->post(route('admin.profile.avatar'), [
            'avatar' => $invalidFile,
        ]);

        $response->assertSessionHasErrors('avatar');
    }
}

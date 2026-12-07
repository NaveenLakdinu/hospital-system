<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NurseOwnProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_open_the_editor_and_update_only_their_own_allowed_fields(): void
    {
        $nurse = User::factory()->create(['role' => 'nurse', 'department' => 'Triage']);
        $other = User::factory()->create(['role' => 'nurse']);

        $this->actingAs($nurse)->get(route('nurse.profile', ['user_id' => $other->id]))
            ->assertOk()->assertSee($nurse->name)->assertSee('Edit Profile')->assertSee(route('nurse.profile.update'))
            ->assertDontSee($other->email);

        $this->patch(route('nurse.profile.update'), [
            'name' => 'Updated nurse', 'email' => 'NURSE-UPDATES@example.test', 'phone' => '0115551234',
            'bio' => 'Updated bio', 'role' => 'admin', 'id' => $other->id, 'user_id' => $other->id,
            'department' => 'Unauthorized change',
        ])->assertRedirect(route('nurse.profile'))->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $nurse->id, 'name' => 'Updated nurse', 'email' => 'nurse-updates@example.test',
            'phone' => '0115551234', 'bio' => 'Updated bio', 'role' => 'nurse',
            'department' => 'Triage', 'email_verified_at' => null,
        ]);
        $this->assertSame($other->name, $other->fresh()->name);
        $this->assertSame($other->email, $other->fresh()->email);

        $this->patch(route('nurse.profile.update'), ['email' => 'nurse-updates@example.test'])->assertSessionHasNoErrors();
        $this->patch(route('nurse.profile.update'), ['email' => $other->email])->assertSessionHasErrors('email');
    }

    public function test_nurse_can_upload_and_replace_their_photo_without_losing_profile_information(): void
    {
        $disk = Storage::fake('public');
        $nurse = User::factory()->create(['role' => 'nurse', 'phone' => '0115551234', 'bio' => 'Existing bio']);
        $otherPath = 'avatars/default.png';
        $disk->put($otherPath, 'shared');
        $nurse->update(['avatar' => $otherPath]);

        $this->actingAs($nurse)->patch(route('nurse.profile.update'), [
            'avatar' => UploadedFile::fake()->image('original.png'),
        ])->assertSessionHas('success');
        $firstPath = $nurse->fresh()->avatar;
        $this->assertStringStartsWith("avatars/nurses/{$nurse->id}/", $firstPath);
        $this->assertStringNotContainsString('original.png', $firstPath);
        $disk->assertExists([$firstPath, $otherPath]);
        $this->assertSame('0115551234', $nurse->fresh()->phone);
        $this->assertSame('Existing bio', $nurse->fresh()->bio);
        $this->assertSame($nurse->email, $nurse->fresh()->email);
        config(['filesystems.disks.public.url' => 'http://localhost/storage']);
        $this->actingAs($nurse->fresh())->get('http://127.0.0.1:8003/nurse/profile')
            ->assertSee('src="/storage/'.$firstPath.'"', false)
            ->assertDontSee('http://localhost/storage/'.$firstPath, false);

        $this->patch(route('nurse.profile.update'), ['name' => 'New name'])->assertSessionHas('success');
        $this->assertSame($firstPath, $nurse->fresh()->avatar);
        $disk->assertExists($firstPath);

        $this->patch(route('nurse.profile.update'), [
            'avatar' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertSessionHas('success');
        $disk->assertMissing($firstPath);
        $disk->assertExists([$nurse->fresh()->avatar, $otherPath]);
    }

    public function test_invalid_or_oversized_photos_are_rejected_without_replacing_the_existing_photo(): void
    {
        $disk = Storage::fake('public');
        $path = 'avatars/existing.png';
        $disk->put($path, 'existing');
        $nurse = User::factory()->create(['role' => 'nurse', 'avatar' => $path]);

        $this->actingAs($nurse)->from(route('nurse.profile'))->patch(route('nurse.profile.update'), [
            'name' => 'Preserve this form value',
            'avatar' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
        ])->assertRedirect(route('nurse.profile'))->assertSessionHasErrors('avatar')
            ->assertSessionHasInput('name', 'Preserve this form value');
        $this->get(route('nurse.profile'))->assertSee('Preserve this form value');

        $this->patch(route('nurse.profile.update'), [
            'avatar' => UploadedFile::fake()->image('too-big.jpg')->size(2049),
        ])->assertSessionHasErrors('avatar');
        $this->assertSame($path, $nurse->fresh()->avatar);
        $disk->assertExists($path);
    }

    public function test_missing_photo_keeps_the_default_profile_presentation(): void
    {
        Storage::fake('public');
        $nurse = User::factory()->create(['role' => 'nurse', 'avatar' => 'avatars/missing.png']);

        $this->actingAs($nurse)->get(route('nurse.profile'))->assertOk()
            ->assertDontSee('alt="Profile photo"', false);
    }

    public function test_guest_and_other_roles_cannot_open_or_submit_the_editor(): void
    {
        $this->get(route('nurse.profile'))->assertRedirect(route('login'));
        $this->patch(route('nurse.profile.update'))->assertRedirect(route('login'));

        foreach (['patient', 'doctor', 'admin', 'pharmacist'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('nurse.profile'))->assertForbidden();
            $this->patch(route('nurse.profile.update'), ['name' => 'Unauthorized'])->assertForbidden();
        }
    }
}

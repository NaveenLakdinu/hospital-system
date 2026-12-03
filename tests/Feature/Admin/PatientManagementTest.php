<?php

namespace Tests\Feature\Admin;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_patients_directory(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $patient = User::factory()->create([
            'name'  => 'Kamal Gunaratne',
            'email' => 'kamal.patient@example.com',
            'role'  => 'patient',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.patients.index'));

        $response->assertStatus(200);
        $response->assertSee('Patient Directory');
        $response->assertSee('Kamal Gunaratne');
        $response->assertSee('kamal.patient@example.com');
    }

    public function test_admin_can_search_patients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $match = User::factory()->create([
            'name'  => 'Sunil Perera',
            'email' => 'sunil.unique@example.com',
            'role'  => 'patient',
        ]);

        $other = User::factory()->create([
            'name'  => 'Anura Kumara',
            'email' => 'anura@example.com',
            'role'  => 'patient',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.patients.index', ['search' => 'Sunil']));

        $response->assertStatus(200);
        $response->assertSee('Sunil Perera');
        $response->assertDontSee('Anura Kumara');
    }

    public function test_admin_can_remove_patient(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $patient = User::factory()->create([
            'name'  => 'Ruwan Silva',
            'email' => 'ruwan@example.com',
            'role'  => 'patient',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.patients.destroy', $patient->id));

        $response->assertRedirect(route('admin.patients.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id' => $patient->id,
        ]);
    }

    public function test_non_admin_cannot_access_patients_directory(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient)->get(route('admin.patients.index'));

        $response->assertStatus(403);
    }
}

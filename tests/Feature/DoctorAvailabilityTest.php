<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_updates_their_own_schedule_and_preserves_capacity_and_existing_appointments(): void
    {
        $doctor = $this->doctor('HOURS-1');
        $otherDoctor = $this->doctor('HOURS-2');
        $patient = User::factory()->create();
        $monday = now()->next('Monday');
        $existing = $doctor->schedules()->create($this->scheduleRow('Monday') + ['max_patients' => 1]);
        $additional = $doctor->schedules()->create($this->scheduleRow('Monday', '14:00', '16:00'));
        $oldDay = $doctor->schedules()->create($this->scheduleRow('Tuesday'));
        $unrelated = $otherDoctor->schedules()->create($this->scheduleRow('Monday'));
        $booked = Appointment::create([
            'appointment_number' => 'HOURS-BOOKED', 'patient_id' => $patient->id, 'doctor_id' => $doctor->id,
            'appointment_date' => $monday->toDateString(), 'appointment_time' => '08:00', 'token_number' => 1,
        ]);

        $this->actingAs($doctor->user)->get(route('doctor.availability.edit'))
            ->assertOk()
            ->assertSee('Working Hours')
            ->assertSee('Additional existing sessions')
            ->assertSee('aria-current="page"', false)
            ->assertDontSee($otherDoctor->user->name);

        $history = route('doctor.patient.history', [$booked, $patient]);
        $this->get($history)->assertOk()->assertSee($patient->name);
        $this->actingAs($otherDoctor->user)->get($history)->assertNotFound();
        $this->actingAs($doctor->user);

        $schedule = $this->week([
            'Monday' => ['enabled' => '1', 'start_time' => '10:00', 'end_time' => '13:30'],
            'Thursday' => ['enabled' => '1', 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
        ]);
        $this->put(route('doctor.availability.update'), ['schedule' => $schedule, 'doctor_id' => $otherDoctor->id])
            ->assertRedirect(route('doctor.availability.edit'))
            ->assertSessionHas('success', 'Working hours saved.');

        $this->assertSame('10:00', substr($existing->refresh()->start_time, 0, 5));
        $this->assertSame(1, $existing->max_patients);
        $this->assertTrue((bool) $additional->refresh()->is_active);
        $this->assertFalse((bool) $oldDay->refresh()->is_active);
        $this->assertSame('08:00', substr($unrelated->refresh()->start_time, 0, 5));
        $this->assertSame('08:00', substr($booked->refresh()->appointment_time, 0, 5));
        $this->assertSame(20, $doctor->schedules()->where('day_of_week', 'Thursday')->sole()->max_patients);

        $this->actingAs($patient)->get(route('appointments.book', $doctor))
            ->assertOk()->assertSee('Thursday')->assertDontSee('Tuesday');
        $this->post(route('appointments.store', $doctor), ['appointment_date' => $monday->toDateString()])
            ->assertSessionHasErrors('appointment_date');
        $this->post(route('appointments.store', $doctor), ['appointment_date' => $monday->copy()->addDay()->toDateString()])
            ->assertSessionHasErrors('appointment_date');
        $this->patch(route('appointments.cancel', $booked))->assertSessionHas('success');
        $this->post(route('appointments.store', $doctor), ['appointment_date' => $monday->toDateString()])
            ->assertRedirect(route('appointments.index'));
        $newBooking = $doctor->appointments()->where('token_number', 2)->sole();
        $this->assertSame('10:00', substr($newBooking->appointment_time, 0, 5));

        $this->actingAs($doctor->user)->put(route('doctor.availability.update'), ['schedule' => $this->week()])
            ->assertRedirect(route('doctor.availability.edit'));
        $this->assertFalse((bool) $additional->refresh()->is_active);
        $this->assertDatabaseCount('doctor_schedules', 5);
    }

    public function test_invalid_hours_do_not_make_partial_changes(): void
    {
        $doctor = $this->doctor('HOURS-3');
        $existing = $doctor->schedules()->create($this->scheduleRow('Monday'));
        $schedule = $this->week([
            'Monday' => ['enabled' => '1', 'start_time' => '17:00', 'end_time' => '08:00'],
            'Tuesday' => ['enabled' => '1'],
            'Wednesday' => ['enabled' => '1', 'start_time' => '08:00:30', 'end_time' => '08:00:20'],
            'Thursday' => ['enabled' => '1', 'start_time' => '09:00', 'end_time' => '09:00'],
        ]);

        $this->actingAs($doctor->user)->from(route('doctor.availability.edit'))
            ->put(route('doctor.availability.update'), ['schedule' => $schedule])
            ->assertSessionHasErrors([
                'schedule.Monday.end_time', 'schedule.Tuesday.start_time',
                'schedule.Wednesday.end_time', 'schedule.Thursday.end_time',
            ]);

        $this->assertSame('08:00', substr($existing->refresh()->start_time, 0, 5));
        $this->assertDatabaseCount('doctor_schedules', 1);
    }

    public function test_only_doctors_with_profiles_can_read_or_update_working_hours(): void
    {
        $edit = route('doctor.availability.edit');
        $update = route('doctor.availability.update');
        $this->get($edit)->assertRedirect(route('login'));
        $this->put($update, ['schedule' => $this->week()])->assertRedirect(route('login'));

        foreach (['nurse', 'patient', 'doctor'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))->get($edit)->assertForbidden();
            $this->put($update, ['schedule' => $this->week()])->assertForbidden();
        }
    }

    private function week(array $overrides = []): array
    {
        return array_replace(array_fill_keys(DoctorSchedule::DAYS, ['enabled' => '0']), $overrides);
    }

    private function scheduleRow(string $day, string $start = '08:00', string $end = '12:00'): array
    {
        return ['day_of_week' => $day, 'start_time' => $start, 'end_time' => $end, 'is_active' => true];
    }

    private function doctor(string $license): Doctor
    {
        return User::factory()->create(['role' => 'doctor'])->doctor()->create([
            'specialization' => 'General Medicine', 'license_number' => $license,
            'qualification' => 'MBBS', 'consultation_fee' => 1000,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\ClinicSetting;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\DoctorMedicineNote;
use App\Models\LabTestBooking;
use App\Models\Medicine;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as ProviderUser;
use Tests\TestCase;

class HospitalWorkflowRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_walk_in_check_in_unlocks_consultation_and_prescription_only_once(): void
    {
        $doctor = $this->createDoctor();
        $patient = User::factory()->create();
        $nurse = User::factory()->create(['role' => 'nurse']);

        $this->actingAs($nurse)->get(route('nurse.walkins.create'))->assertOk();
        $this->post(route('nurse.walkins.store'), [
            'patient_type' => 'existing',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'reason_for_visit' => 'Follow-up',
        ])->assertSessionHasNoErrors();

        $appointment = Appointment::sole();
        $this->actingAs($doctor->user)->get(route('doctor.consultation.show', $appointment))->assertForbidden();

        $this->actingAs($nurse)->get(route('nurse.vitals.create', $appointment))->assertOk()
            ->assertSeeInOrder(['aria-current="page"', 'Vital Signs'], false);
        $vitals = ['temperature' => 36.7, 'systolic_bp' => 120, 'diastolic_bp' => 80, 'pulse' => 72, 'weight' => 70];
        $this->post(route('nurse.vitals.store', $appointment), $vitals)->assertRedirect(route('nurse.vitals.summary', $appointment));
        $this->get(route('nurse.vitals.summary', $appointment))->assertOk()
            ->assertSeeInOrder(['aria-current="page"', 'Vital Signs'], false);
        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'waiting', 'approved_by' => $nurse->id]);

        $this->actingAs($doctor->user)->get(route('doctor.dashboard'))->assertSee(route('doctor.consultation.show', $appointment));
        $this->get(route('doctor.consultation.show', $appointment))->assertOk()
            ->assertSeeInOrder(['aria-current="page"', 'Consultation'], false);
        $this->assertNotNull($appointment->refresh()->consultation_started_at);
        $this->get(route('doctor.patient.history', [$appointment, $patient]))->assertOk()
            ->assertSeeInOrder(['aria-current="page"', 'Patient History'], false);

        $this->actingAs($nurse)->post(route('nurse.vitals.store', $appointment), array_replace($vitals, ['pulse' => 80]))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('vital_signs', ['appointment_id' => $appointment->id, 'pulse' => 72]);

        $this->actingAs($doctor->user)->post(route('doctor.consultation.store', $appointment), ['diagnosis' => 'Test diagnosis'])
            ->assertSessionHasNoErrors();
        $consultation = Consultation::sole();
        $this->get(route('doctor.prescription.create', $consultation))->assertOk()
            ->assertSeeInOrder(['aria-current="page"', 'Prescriptions'], false);

        $url = route('doctor.prescription.store', $consultation);
        $data = ['medicine_name' => 'Test medicine', 'dosage' => 'Test dose', 'frequency' => 'Test frequency', 'duration' => 'Test duration'];
        $this->post($url, $data)->assertSessionHasNoErrors();
        $prescription = $appointment->prescriptions()->sole();
        $this->post($url, $data)->assertRedirect(route('doctor.prescription.summary', $prescription));
        $this->assertDatabaseCount('prescriptions', 1);
        $this->assertDatabaseCount('prescription_items', 1);
        $this->assertSame('Completed', $appointment->refresh()->status);
        $this->get(route('doctor.prescription.summary', $prescription))->assertOk()
            ->assertSeeInOrder(['aria-current="page"', 'Prescriptions'], false);
    }

    public function test_cancellation_frees_capacity_without_reissuing_an_existing_token(): void
    {
        $doctor = $this->createDoctor();
        $patient = User::factory()->create();
        $date = now()->addDay();
        $doctor->schedules()->create([
            'day_of_week' => $date->format('l'), 'start_time' => '08:00', 'end_time' => '12:00', 'max_patients' => 2,
        ]);

        $this->actingAs($patient)->get(route('appointments.book', $doctor))->assertOk();
        $url = route('appointments.store', $doctor);
        $data = ['appointment_date' => $date->toDateString()];
        $this->post($url, $data)->assertRedirect(route('appointments.index'));
        $this->post($url, $data)->assertRedirect(route('appointments.index'));
        $this->post($url, $data)->assertSessionHasErrors('appointment_date');

        $first = Appointment::where('token_number', 1)->sole();
        $this->from(route('appointments.index'))->patch(route('appointments.cancel', $first))->assertSessionHas('success');
        $this->post($url, $data)->assertRedirect(route('appointments.index'));
        $this->assertSame([1, 2, 3], Appointment::orderBy('token_number')->pluck('token_number')->all());
        $this->get(route('appointments.index'))->assertOk();
    }

    public function test_pharmacy_dispenses_once_and_leaves_unfillable_notes_pending(): void
    {
        $doctor = $this->createDoctor();
        $patient = User::factory()->create();
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $appointment = Appointment::create([
            'appointment_number' => 'TEST-PHARMACY',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '08:00',
            'token_number' => 1,
        ]);

        $this->actingAs($pharmacist)->get(route('pharmacist.profile.edit'))->assertOk();
        $this->get(route('pharmacist.medicines.index'))->assertOk();
        $this->post(route('pharmacist.medicines.store'), [
            'name' => 'Example medicine',
            'dosage_form' => 'Tablets',
            'stock_qty' => 5,
            'price' => 10,
        ])->assertSessionHasNoErrors();

        $medicine = Medicine::sole();
        $data = ['appointment_id' => $appointment->id, 'medicine_id' => $medicine->id, 'quantity' => 3];

        $this->actingAs($doctor->user)->get(route('doctor.prescribe.create'))
            ->assertOk()->assertSee(route('doctor.prescribe.store'))->assertSee('Example medicine');
        $this->post(route('doctor.prescribe.store'), $data)->assertRedirect(route('doctor.prescribe.create'));
        $this->post(route('doctor.prescribe.store'), $data)->assertRedirect(route('doctor.prescribe.create'));
        [$first, $second] = DoctorMedicineNote::orderBy('id')->get();

        $this->actingAs($pharmacist)->get(route('pharmacist.prescriptions.index'))->assertOk();
        $this->patch(route('pharmacist.prescriptions.dispense', $first))->assertSessionHas('success');
        $this->patch(route('pharmacist.prescriptions.dispense', $first))->assertSessionHas('error');
        $this->patch(route('pharmacist.prescriptions.dispense', $second))->assertSessionHas('error');
        $this->assertSame('Issued', $first->refresh()->status);
        $this->assertSame('Received', $second->refresh()->status);
        $this->assertSame(2, $medicine->refresh()->stock_quantity);
        $this->assertSame(2, $medicine->stock_qty);

        $this->delete(route('pharmacist.medicines.destroy', $medicine))->assertSessionHas('error');
        $this->assertModelExists($medicine);
    }

    public function test_patients_cannot_cancel_lab_bookings_after_collection(): void
    {
        $patient = User::factory()->create();
        $this->actingAs($patient)->post(route('lab.store'), [
            'test_name' => 'Test example',
            'category' => 'Example',
            'booking_date' => now()->addDay()->toDateString(),
        ])->assertRedirect(route('lab.my_bookings'));

        $booking = LabTestBooking::sole();
        $booking->update(['status' => LabTestBooking::STATUS_SAMPLE_COLLECTED]);

        $this->from(route('lab.my_bookings'))->patch(route('lab.cancel', $booking))->assertSessionHasErrors('booking');
        $this->assertSame(LabTestBooking::STATUS_SAMPLE_COLLECTED, $booking->refresh()->status);
        $this->get(route('lab.my_bookings'))->assertOk();
    }

    public function test_chatbot_handles_invalid_input_and_keeps_provider_errors_private(): void
    {
        config(['services.openai.key' => 'test-key', 'services.openai.model' => 'test-model']);
        Http::preventStrayRequests();
        Http::fake(['https://api.openai.com/v1/responses' => Http::response(['error' => ['message' => 'private upstream error']], 403)]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('chatbot.ask'), ['message' => ['bad input']])->assertUnprocessable();
        Http::assertNothingSent();

        $response = $this->postJson(route('chatbot.ask'), ['message' => 'Test message'])
            ->assertOk()
            ->assertJsonStructure(['reply', 'response', 'answer', 'message'])
            ->assertJsonMissing(['reply' => 'private upstream error'])
            ->assertDontSee('private upstream error');
        $this->assertNotSame('', trim((string) $response->json('reply')));
        Http::assertSentCount(1);
    }

    public function test_chatbot_uses_vertex_express_header_auth_for_aq_api_keys(): void
    {
        config(['services.gemini.key' => 'AQ.test-express-key']);
        Http::preventStrayRequests();
        Http::fake([
            'aiplatform.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Vertex response']]]],
                ],
            ]),
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('chatbot.ask'), ['message' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('reply', 'Vertex response');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'aiplatform.googleapis.com/v1/publishers/google/models/')
                && str_contains($request->url(), ':generateContent')
                && ! str_contains($request->url(), 'key=')
                && $request->hasHeader('x-goog-api-key', 'AQ.test-express-key');
        });
        Http::assertSentCount(1);
    }

    public function test_chatbot_retries_aq_key_on_gemini_endpoint_when_vertex_is_disabled(): void
    {
        config(['services.gemini.key' => 'AQ.test-express-key']);
        Http::preventStrayRequests();
        Http::fake([
            'aiplatform.googleapis.com/*' => Http::response([
                'error' => [
                    'status' => 'PERMISSION_DENIED',
                    'details' => [['reason' => 'SERVICE_DISABLED']],
                ],
            ], 403),
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Gemini fallback response']]]],
                ],
            ]),
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('chatbot.ask'), ['message' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('reply', 'Gemini fallback response');

        Http::assertSentCount(2);
        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'generativelanguage.googleapis.com/v1beta/models/')
                && $request->hasHeader('x-goog-api-key', 'AQ.test-express-key');
        });
    }

    public function test_chatbot_injects_live_clinic_directory_into_gemini_system_instruction(): void
    {
        config(['services.gemini.key' => 'test-key']);
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Directory-aware response']]]],
                ],
            ]),
        ]);

        ClinicSetting::setValue('clinic_name', 'Test Family Clinic');
        ClinicSetting::setValue('clinic_address', '123 Test Road');
        ClinicSetting::setValue('clinic_phone', '+94 11 123 4567');
        ClinicSetting::setValue('opening_time', '08:00');
        ClinicSetting::setValue('closing_time', '18:00');

        Specialty::create([
            'name' => 'Cardiology',
            'slug' => 'cardiology',
            'is_active' => true,
        ]);

        $doctor = $this->createDoctor();
        $doctor->user->update(['name' => 'Siripala']);
        $doctor->update([
            'qualification' => 'MBBS, MD',
            'consultation_fee' => 2500,
            'room_number' => 'Room 03',
        ]);
        $doctor->schedules()->create([
            'day_of_week' => 'Monday',
            'start_time' => '09:00',
            'end_time' => '13:00',
            'max_patients' => 5,
        ]);

        $message = 'When is Dr. Siripala available and what is the fee?';

        $this->actingAs(User::factory()->create())
            ->postJson(route('chatbot.ask'), ['message' => $message])
            ->assertOk()
            ->assertJsonPath('reply', 'Directory-aware response');

        Http::assertSent(function ($request) use ($message) {
            $data = $request->data();
            $system = (string) data_get($data, 'systemInstruction.parts.0.text', '');
            $userText = (string) data_get($data, 'contents.0.parts.0.text', '');

            return str_contains($system, 'Test Family Clinic')
                && str_contains($system, '123 Test Road')
                && str_contains($system, '+94 11 123 4567')
                && str_contains($system, '08:00 - 18:00')
                && str_contains($system, 'Cardiology')
                && str_contains($system, 'Dr. Siripala')
                && str_contains($system, 'MBBS, MD')
                && str_contains($system, 'LKR 2,500.00')
                && str_contains($system, 'Monday 09:00-13:00')
                && ! str_contains($system, 'MediCare24')
                && $userText === $message;
        });
    }

    public function test_chatbot_falls_back_to_real_clinic_data_when_gemini_is_not_configured(): void
    {
        config(['services.gemini.key' => '']);
        Http::preventStrayRequests();

        ClinicSetting::setValue('clinic_name', 'Test Family Clinic');
        Specialty::create([
            'name' => 'Cardiology',
            'slug' => 'cardiology',
            'is_active' => true,
        ]);

        $doctor = $this->createDoctor();
        $doctor->user->update(['name' => 'Nimal Perera']);
        $doctor->schedules()->create([
            'day_of_week' => 'Monday',
            'start_time' => '08:00',
            'end_time' => '12:00',
            'max_patients' => 5,
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('chatbot.ask'), ['message' => 'Which doctors are available?'])
            ->assertOk()
            ->assertSee('Test Family Clinic')
            ->assertSee('Dr. Nimal Perera')
            ->assertSee('General Medicine')
            ->assertSee('Cardiology')
            ->assertSee('Monday 08:00-12:00');

        Http::assertNothingSent();
    }

    public function test_admin_can_view_and_export_appointment_reports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->get(route('admin.reports.export'))->assertOk()->assertStreamed();
        $this->getJson(route('admin.reports.export', ['end_date' => 'bad-date']))
            ->assertUnprocessable()->assertJsonValidationErrors('end_date');
    }

    public function test_clinic_booking_limits_and_chatbot_switch_are_enforced(): void
    {
        ClinicSetting::setValue('advance_booking_days', '2');
        ClinicSetting::setValue('max_tokens_per_session', '1');
        ClinicSetting::setValue('allow_ai_chatbot', '0');
        Http::preventStrayRequests();

        $doctor = $this->createDoctor();
        $date = now()->addDay();
        $doctor->schedules()->create([
            'day_of_week' => $date->format('l'), 'start_time' => '08:00', 'end_time' => '12:00', 'max_patients' => 3,
        ]);

        $this->actingAs(User::factory()->create());
        $url = route('appointments.store', $doctor);
        $this->post($url, ['appointment_date' => now()->addDays(3)->toDateString()])
            ->assertSessionHasErrors('appointment_date');
        $this->post($url, ['appointment_date' => $date->toDateString()])->assertRedirect(route('appointments.index'));
        $this->post($url, ['appointment_date' => $date->toDateString()])->assertSessionHasErrors('appointment_date');
        $this->postJson(route('chatbot.ask'), ['message' => 'Test message'])->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_invalid_filters_and_lab_status_return_validation_errors(): void
    {
        $this->getJson(route('doctors.index', ['query' => ['invalid']]))
            ->assertUnprocessable()->assertJsonValidationErrors('query');

        $patient = User::factory()->create();
        $booking = LabTestBooking::create([
            'user_id' => $patient->id, 'test_name' => 'Synthetic test', 'category' => 'QA',
            'reference_no' => 'LAB-QA-01', 'booking_date' => now()->toDateString(), 'status' => 'Confirmed',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'nurse']))
            ->patchJson(route('nurse.lab-bookings.update-status', $booking), ['status' => 'invalid'])
            ->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->assertSame('Confirmed', $booking->refresh()->status);
    }

    public function test_unverified_patient_is_prompted_before_opening_verified_dashboard(): void
    {
        $this->actingAs(User::factory()->unverified()->create())
            ->get(route('dashboard'))->assertRedirect(route('verification.notice'));
    }

    public function test_google_login_rejects_unverified_email_without_linking_an_account(): void
    {
        $patient = User::factory()->create();
        $profile = (new ProviderUser())->setRaw(['email_verified' => false])->map([
            'id' => 'qa-provider-id', 'email' => $patient->email,
        ]);
        Socialite::shouldReceive('driver->user')->withNoArgs()->once()->andReturn($profile);

        $this->get(route('social.callback', 'google'))->assertRedirect(route('login'))->assertSessionHasErrors('social');
        $this->assertGuest();
        $this->assertNull($patient->refresh()->provider_id);
    }

    public function test_home_booking_cards_link_to_the_existing_service_routes(): void
    {
        $this->actingAs(User::factory()->create())->get(route('home'))
            ->assertOk()
            ->assertSee(route('doctors.index', ['specialty' => 'Dentist']))
            ->assertSee(route('chatbot.index'))
            ->assertDontSee('/appointments"');
    }

    private function createDoctor(): Doctor
    {
        return User::factory()->create(['role' => 'doctor'])->doctor()->create([
            'specialization' => 'General Medicine',
            'license_number' => fake()->unique()->numerify('TEST-#####'),
            'qualification' => 'MBBS',
            'consultation_fee' => 1000,
        ]);
    }
}

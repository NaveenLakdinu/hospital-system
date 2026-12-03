<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ClinicalPrescriptionDispensingTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_prescription_reaches_pharmacy_and_is_dispensed_only_once(): void
    {
        $consultation = $this->consultation();
        $doctor = $consultation->doctor->user;
        $patient = $consultation->patient;
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $medicine = Medicine::create(['name' => 'QA Tablets', 'stock_qty' => 8, 'price' => 10]);

        $this->post(route('login'), ['email' => $doctor->email, 'password' => 'password'])
            ->assertRedirect(route('doctor.dashboard'));
        $this->get(route('doctor.consultation.show', $consultation->appointment))->assertOk();
        $create = route('doctor.prescription.create', $consultation);
        $store = route('doctor.prescription.store', $consultation);
        $data = $this->item('QA Tablets', 3);
        $this->get($create)->assertOk()->assertSee('QA Tablets');

        $this->from($create)->post($store, array_replace($data, ['quantity' => 0]))
            ->assertRedirect($create)->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('prescriptions', 0);

        $this->post($store, $data + ['patient_id' => $pharmacist->id, 'doctor_id' => 999])->assertSessionHasNoErrors();
        $prescription = Prescription::sole();
        $this->assertSame($patient->id, $prescription->patient_id);
        $this->assertSame($consultation->doctor_id, $prescription->doctor_id);
        $this->assertSame($consultation->appointment_id, $prescription->appointment_id);
        $this->assertSame($consultation->id, $prescription->consultation_id);
        $this->post($store, $data)->assertRedirect(route('doctor.prescription.summary', $prescription));
        $this->assertDatabaseCount('prescriptions', 1);
        $this->assertDatabaseCount('prescription_items', 1);
        $this->assertDatabaseCount('doctor_medicine_notes', 0);
        $this->post(route('logout'))->assertRedirect('/');

        $this->post(route('login'), ['email' => $pharmacist->email, 'password' => 'password'])
            ->assertRedirect(route('pharmacist.dashboard'));
        $queue = route('pharmacist.clinical-prescriptions.index');
        $detail = route('pharmacist.clinical-prescriptions.show', $prescription);
        $dispense = route('pharmacist.clinical-prescriptions.dispense', $prescription);
        $this->get($queue)->assertOk()->assertSee($detail)->assertSee($patient->name)->assertSee($doctor->name);
        $this->get($detail)->assertOk()->assertSee('QA Tablets')->assertSee('QA frequency')->assertSee('QA duration')
            ->assertSee('QA instructions')->assertSee('QA dose');
        $this->patch($dispense, ['quantities' => [$prescription->items()->sole()->id => 7]])
            ->assertRedirect($detail);
        $this->assertSame(5, $medicine->refresh()->display_stock);
        $this->assertSame(5, $medicine->stock_quantity);
        $this->assertSame(3, $prescription->items()->sole()->quantity);
        $this->assertSame($pharmacist->id, $prescription->refresh()->dispensed_by);
        $this->assertNotNull($prescription->dispensed_at);
        $this->from($detail)->patch($dispense)->assertSessionHasErrors('prescription');
        $this->assertSame(5, $medicine->refresh()->display_stock);
        $this->get($queue)->assertDontSee($detail);
        $this->get(route('pharmacist.clinical-prescriptions.index', ['status' => 'dispensed']))
            ->assertSee($detail);
        $this->get($detail)->assertSee('Dispensed by')->assertDontSee('Dispense Prescription');

        $this->actingAs($doctor)->delete(route('doctor.consultation.destroy', $consultation->appointment))
            ->assertSessionHas('error');
        $this->get(route('doctor.patient.history', [$consultation->appointment, $patient]))
            ->assertOk()->assertSee('QA Tablets');
        $this->assertModelExists($patient);
        $this->assertModelExists($prescription);
    }

    public function test_stock_and_quantities_roll_back_on_failure_and_legacy_quantity_is_confirmed(): void
    {
        $consultation = $this->consultation();
        $prescription = $this->prescription($consultation);
        $first = $prescription->items()->create($this->item('A Tablets'));
        $prescription->items()->create($this->item('B Tablets', 3));
        $medicineA = Medicine::create(['name' => 'A Tablets', 'stock_qty' => 0, 'price' => 0]);
        DB::table('medicines')->where('id', $medicineA->id)->update(['stock_quantity' => 4, 'unit_price' => 11]);
        $medicineB = Medicine::create(['name' => 'B Tablets', 'stock_qty' => 2, 'price' => 10]);

        $this->actingAs(User::factory()->create(['role' => 'pharmacist']));
        $detail = route('pharmacist.clinical-prescriptions.show', $prescription);
        $dispense = route('pharmacist.clinical-prescriptions.dispense', $prescription);
        $this->get($detail)->assertSee('Confirm units');
        $this->from($detail)->patch($dispense)->assertSessionHasErrors("quantities.{$first->id}");
        $this->patch($dispense, ['quantities' => [$first->id => 4]])->assertSessionHasErrors('inventory');
        $this->assertSame(4, $medicineA->refresh()->display_stock);
        $this->assertSame(2, $medicineB->refresh()->display_stock);
        $this->assertNull($first->refresh()->quantity);
        $this->assertFalse($prescription->refresh()->isDispensed());

        $medicineB->setInventoryStock(3);
        $this->patch($dispense, ['quantities' => [$first->id => 4]])->assertRedirect($detail);
        $this->assertSame(0, $medicineA->refresh()->display_stock);
        $this->assertSame(11.0, (float) $medicineA->display_price);
        $this->assertSame(0, $medicineB->refresh()->display_stock);
        $this->assertSame(4, $first->refresh()->quantity);
    }

    public function test_ambiguous_inventory_and_unauthorized_roles_cannot_dispense(): void
    {
        $consultation = $this->consultation();
        $prescription = $this->prescription($consultation);
        $prescription->items()->create($this->item('QA Ambiguous', 2));
        $a = Medicine::create(['name' => 'QA Ambiguous', 'stock_qty' => 7]);
        $b = Medicine::create(['name' => 'qa ambiguous', 'stock_qty' => 8]);
        $queue = route('pharmacist.clinical-prescriptions.index');
        $detail = route('pharmacist.clinical-prescriptions.show', $prescription);
        $dispense = route('pharmacist.clinical-prescriptions.dispense', $prescription);

        $this->get($queue)->assertRedirect(route('login'));
        foreach ([$consultation->patient, $consultation->doctor->user, User::factory()->create(['role' => 'nurse']), User::factory()->create(['role' => 'admin'])] as $user) {
            $this->actingAs($user)->get($queue)->assertForbidden();
            $this->get($detail)->assertForbidden();
            $this->patch($dispense)->assertForbidden();
        }

        $otherDoctor = $this->consultation()->doctor->user;
        $this->actingAs($otherDoctor)->post(route('doctor.prescription.store', $consultation), $this->item('QA Ambiguous', 2))
            ->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => 'pharmacist']))->from($detail)
            ->patch($dispense)->assertSessionHasErrors('inventory');
        $this->assertFalse($prescription->refresh()->isDispensed());
        $this->assertSame(7, $a->refresh()->display_stock);
        $this->assertSame(8, $b->refresh()->display_stock);
    }

    private function consultation(): Consultation
    {
        $doctor = User::factory()->create(['role' => 'doctor'])->doctor()->create([
            'specialization' => 'General', 'license_number' => fake()->unique()->numerify('RX-QA-#####'),
            'qualification' => 'MBBS', 'consultation_fee' => 10,
        ]);
        $patient = User::factory()->create();
        $appointment = Appointment::create([
            'appointment_number' => fake()->unique()->numerify('RX-#####'), 'patient_id' => $patient->id,
            'doctor_id' => $doctor->id, 'appointment_date' => now()->toDateString(),
            'appointment_time' => '09:00', 'token_number' => 1, 'status' => 'Confirmed', 'nurse_approved_at' => now(),
        ]);

        return Consultation::create([
            'appointment_id' => $appointment->id, 'doctor_id' => $doctor->id,
            'patient_id' => $patient->id, 'diagnosis' => 'QA diagnosis',
        ]);
    }

    private function prescription(Consultation $consultation): Prescription
    {
        return $consultation->prescription()->create([
            'appointment_id' => $consultation->appointment_id,
            'doctor_id' => $consultation->doctor_id,
            'patient_id' => $consultation->patient_id,
        ]);
    }

    private function item(string $name, ?int $quantity = null): array
    {
        return [
            'medicine_name' => $name, 'dosage' => 'QA dose', 'frequency' => 'QA frequency',
            'duration' => 'QA duration', 'instructions' => 'QA instructions', 'quantity' => $quantity,
        ];
    }
}

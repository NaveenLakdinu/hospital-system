<?php

namespace Database\Seeders;

use App\Models\LabTestBooking;
use App\Models\User;
use Illuminate\Database\Seeder;

class LabTestBookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patient = User::where('role', 'patient')->first() ?? User::firstOrCreate(
            ['email' => 'patient@familycare.com'],
            [
                'name' => 'Nimal Perera',
                'password' => bcrypt('password123'),
                'role' => 'patient',
            ]
        );

        $demoBookings = [
            [
                'reference_no' => 'LAB-DEMO-001',
                'test_name' => 'Full Blood Count (FBC/CBC)',
                'category' => 'Hematology',
                'booking_date' => now()->toDateString(),
                'status' => 'Pending',
                'staff_notes' => 'Patient advised 10h fasting before morning venipuncture.',
                'completed_at' => null,
            ],
            [
                'reference_no' => 'LAB-DEMO-002',
                'test_name' => 'Fasting Blood Sugar (FBS)',
                'category' => 'Biochemistry',
                'booking_date' => now()->toDateString(),
                'status' => 'Sample Collected',
                'staff_notes' => 'Blood sample collected via EDTA tube at 08:30 AM by Nurse station. Sent to analyzer.',
                'completed_at' => null,
            ],
            [
                'reference_no' => 'LAB-DEMO-003',
                'test_name' => 'Lipid Profile (Cholesterol Panel)',
                'category' => 'Biochemistry',
                'booking_date' => now()->subDay()->toDateString(),
                'status' => 'Completed',
                'staff_notes' => 'All lipid parameters analyzed. Normal range. Verified by clinical pathologist.',
                'completed_at' => now()->subHours(4),
            ],
            [
                'reference_no' => 'LAB-DEMO-004',
                'test_name' => 'Serum Creatinine & eGFR',
                'category' => 'Renal Function',
                'booking_date' => now()->addDays(2)->toDateString(),
                'status' => 'Confirmed',
                'staff_notes' => 'Scheduled appointment confirmed for upcoming clinic routine checkup.',
                'completed_at' => null,
            ],
        ];

        foreach ($demoBookings as $data) {
            LabTestBooking::firstOrCreate(
                ['reference_no' => $data['reference_no']],
                array_merge($data, ['user_id' => $patient->id])
            );
        }
    }
}

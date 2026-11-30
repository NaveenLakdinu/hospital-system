<?php

namespace Database\Seeders;

use App\Models\ClinicRoom;
use App\Models\ClinicSetting;
use App\Models\Specialty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClinicSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Info
            ['key' => 'clinic_name', 'value' => 'Family Care Medical Center', 'group' => 'general'],
            ['key' => 'clinic_address', 'value' => 'Main Street, Maho Road, Yapahuwa, Kurunegala, Sri Lanka', 'group' => 'general'],
            ['key' => 'clinic_phone', 'value' => '+94 37 227 1234', 'group' => 'general'],
            ['key' => 'clinic_email', 'value' => 'info@familycare.lk', 'group' => 'general'],
            ['key' => 'opening_time', 'value' => '08:00', 'group' => 'general'],
            ['key' => 'closing_time', 'value' => '20:00', 'group' => 'general'],
            ['key' => 'default_consultation_fee', 'value' => '1500', 'group' => 'general'],
            ['key' => 'max_tokens_per_session', 'value' => '25', 'group' => 'general'],

            // System Rules & Feature Toggles
            ['key' => 'allow_online_booking', 'value' => '1', 'group' => 'rules'],
            ['key' => 'allow_patient_registration', 'value' => '1', 'group' => 'rules'],
            ['key' => 'allow_ai_chatbot', 'value' => '1', 'group' => 'rules'],
            ['key' => 'advance_booking_days', 'value' => '7', 'group' => 'rules'],

            // Announcement & Notices
            ['key' => 'announcement_enabled', 'value' => '0', 'group' => 'announcement'],
            ['key' => 'announcement_message', 'value' => 'Notice: Clinic will operate on special holiday hours this Poya Day (8:00 AM - 1:00 PM). Emergency services remain open.', 'group' => 'announcement'],
        ];

        foreach ($settings as $setting) {
            ClinicSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }

        // Medical Specialties
        $specialties = [
            [
                'name' => 'General Physician & Anesthesiologist',
                'description' => 'Comprehensive family medicine, emergency triage, and perioperative clinical care.',
            ],
            [
                'name' => 'Pediatrician',
                'description' => 'Specialized healthcare, immunization, and developmental monitoring for infants and children.',
            ],
            [
                'name' => 'Cardiologist',
                'description' => 'Heart health assessments, ECG analysis, hypertension control, and cardiovascular consultations.',
            ],
            [
                'name' => 'Dentist',
                'description' => 'Oral hygiene, preventive dental examinations, cavity restorations, and periodontal care.',
            ],
            [
                'name' => 'Gynecologist',
                'description' => 'Women\'s reproductive health, antenatal care, maternal wellness, and ultrasound reviews.',
            ],
            [
                'name' => 'Physiotherapist',
                'description' => 'Musculoskeletal rehabilitation, chronic joint pain therapy, and mobility recovery programs.',
            ],
        ];

        foreach ($specialties as $item) {
            Specialty::updateOrCreate(
                ['name' => $item['name']],
                [
                    'slug' => Str::slug($item['name']),
                    'description' => $item['description'],
                    'is_active' => true,
                ]
            );
        }

        // Consultation Rooms
        $rooms = [
            [
                'room_number' => 'Room 01',
                'name' => 'Main Consultation Suite',
                'floor' => 'Ground Floor',
                'is_available' => true,
            ],
            [
                'room_number' => 'Room 02',
                'name' => 'Pediatric & Family Suite',
                'floor' => 'Ground Floor',
                'is_available' => true,
            ],
            [
                'room_number' => 'Room 03',
                'name' => 'Specialist Examination Room',
                'floor' => '1st Floor',
                'is_available' => true,
            ],
            [
                'room_number' => 'Pharmacy Counter',
                'name' => 'Dispensary & Medication Verification Counter',
                'floor' => 'Ground Floor',
                'is_available' => true,
            ],
        ];

        foreach ($rooms as $room) {
            ClinicRoom::updateOrCreate(
                ['room_number' => $room['room_number']],
                [
                    'name' => $room['name'],
                    'floor' => $room['floor'],
                    'is_available' => $room['is_available'],
                ]
            );
        }
    }
}

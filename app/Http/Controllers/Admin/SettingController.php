<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicRoom;
use App\Models\ClinicSetting;
use App\Models\Specialty;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display the clinic settings, specialties, and rooms management dashboard.
     */
    public function index()
    {
        $settings = ClinicSetting::pluck('value', 'key')->all();
        $specialties = Specialty::latest()->get();
        $rooms = ClinicRoom::orderBy('room_number')->get();

        return view('admin.settings.index', compact('settings', 'specialties', 'rooms'));
    }

    /**
     * Update general clinic details.
     */
    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'clinic_name'              => ['required', 'string', 'max:255'],
            'clinic_address'           => ['required', 'string', 'max:500'],
            'clinic_phone'             => ['required', 'string', 'max:50'],
            'clinic_email'             => ['required', 'email', 'max:255'],
            'opening_time'             => ['required', 'string', 'max:10'],
            'closing_time'             => ['required', 'string', 'max:10'],
            'default_consultation_fee' => ['required', 'numeric', 'min:0'],
            'max_tokens_per_session'   => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        foreach ($validated as $key => $value) {
            ClinicSetting::setValue($key, (string) $value, 'general');
        }

        return redirect()->route('admin.settings.index', ['tab' => 'general'])
            ->with('success', 'General clinic details updated successfully.');
    }

    /**
     * Update system rules and feature toggles.
     */
    public function updateRules(Request $request)
    {
        $validated = $request->validate([
            'advance_booking_days'       => ['required', 'integer', 'min:1', 'max:90'],
            'allow_online_booking'       => ['nullable', 'boolean'],
            'allow_patient_registration' => ['nullable', 'boolean'],
            'allow_ai_chatbot'           => ['nullable', 'boolean'],
        ]);

        ClinicSetting::setValue('allow_online_booking', $request->boolean('allow_online_booking') ? '1' : '0', 'rules');
        ClinicSetting::setValue('allow_patient_registration', $request->boolean('allow_patient_registration') ? '1' : '0', 'rules');
        ClinicSetting::setValue('allow_ai_chatbot', $request->boolean('allow_ai_chatbot') ? '1' : '0', 'rules');
        ClinicSetting::setValue('advance_booking_days', (string) $validated['advance_booking_days'], 'rules');

        return redirect()->route('admin.settings.index', ['tab' => 'rules'])
            ->with('success', 'System booking rules and feature toggles updated successfully.');
    }

    /**
     * Update clinic holiday or announcement notice.
     */
    public function updateAnnouncement(Request $request)
    {
        $request->validate([
            'announcement_enabled' => ['nullable', 'boolean'],
            'announcement_message' => ['nullable', 'string', 'max:1000'],
        ]);

        ClinicSetting::setValue('announcement_enabled', $request->boolean('announcement_enabled') ? '1' : '0', 'announcement');
        ClinicSetting::setValue('announcement_message', (string) ($request->input('announcement_message') ?? ''), 'announcement');

        return redirect()->route('admin.settings.index', ['tab' => 'rules'])
            ->with('success', 'Clinic announcement notice updated successfully.');
    }
}

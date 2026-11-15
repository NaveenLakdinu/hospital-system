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
}

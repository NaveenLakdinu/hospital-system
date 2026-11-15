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
}

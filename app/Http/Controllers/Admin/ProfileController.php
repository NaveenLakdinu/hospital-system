<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the admin profile edit view with clinic oversight statistics.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $totalDoctors = Doctor::count();
        $totalNurses = User::where('role', 'nurse')->count();
        $totalPharmacists = User::where('role', 'pharmacist')->count();
        $totalPatients = User::where('role', 'patient')->count();
        $totalAppointments = Appointment::count();

        return view('admin.profile.edit', compact(
            'user',
            'totalDoctors',
            'totalNurses',
            'totalPharmacists',
            'totalPatients',
            'totalAppointments'
        ));
    }
}

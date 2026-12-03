<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\ClinicRoom;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    /**
     * Display a listing of all doctors.
     */
    public function index(Request $request)
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

        $doctors = Doctor::has('user')
            ->with(['user', 'schedules'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('specialization', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.doctors.index', compact('doctors', 'search'));
    }

    /**
     * Show the form for onboarding a new doctor.
     */
    public function create()
    {
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        $rooms = ClinicRoom::where('is_available', true)->orderBy('room_number')->get();

        return view('admin.doctors.create', compact('specialties', 'rooms'));
    }

    /**
     * Show the form for editing the specified doctor.
     */
    public function edit(Doctor $doctor)
    {
        $doctor->load('user');
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        $rooms = ClinicRoom::where('is_available', true)->orderBy('room_number')->get();

        return view('admin.doctors.edit', compact('doctor', 'specialties', 'rooms'));
    }

    /**
     * Store a newly onboarded doctor and create their user login account.
     */
    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'specialization' => ['required', 'string', 'max:255'],
            'license_number' => ['required', 'string', 'max:100', 'unique:doctors,license_number'],
            'qualification' => ['required', 'string', 'max:255'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'room_number' => ['nullable', 'string', 'max:50'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Create Login User Account with role 'doctor' & verified timestamp
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
                'email_verified_at' => now(),
            ]);

            // 2. Create Doctor Profile linked to this user
            Doctor::create([
                'user_id' => $user->id,
                'specialization' => $validated['specialization'],
                'license_number' => $validated['license_number'],
                'qualification' => $validated['qualification'],
                'consultation_fee' => $validated['consultation_fee'],
                'room_number' => $validated['room_number'] ?? null,
                'bio' => $validated['bio'] ?? null,
            ]);
        });
        return redirect()
            ->route('admin.doctors.index')
            ->with('success', "Doctor onboarded successfully! Login Email: {$validated['email']}");
    }

    /**
     * Update the specified doctor details and optional password reset.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $user = $doctor->user;

        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . ($user ? $user->id : '')],
            'password'         => ['nullable', 'string', 'min:8'],
            'specialization'   => ['required', 'string', 'max:255'],
            'license_number'   => ['required', 'string', 'max:100', 'unique:doctors,license_number,' . $doctor->id],
            'qualification'    => ['required', 'string', 'max:255'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'room_number'      => ['nullable', 'string', 'max:50'],
            'bio'              => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($doctor, $user, $validated) {
            if ($user) {
                $userData = [
                    'name'  => $validated['name'],
                    'email' => $validated['email'],
                ];
                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }
                $user->update($userData);
            }

            $doctor->update([
                'specialization'   => $validated['specialization'],
                'license_number'   => $validated['license_number'],
                'qualification'    => $validated['qualification'],
                'consultation_fee' => $validated['consultation_fee'],
                'room_number'      => $validated['room_number'] ?? null,
                'bio'              => $validated['bio'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', "Doctor [{$validated['name']}] details updated successfully.");
    }
    

    /**
     * Remove the specified doctor.
     */
    public function destroy(Doctor $doctor)
    {
        if ($doctor->user) {
            $doctor->user->delete();
        } else {
            $doctor->delete();
        }

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'Doctor account removed successfully.');
    }
}

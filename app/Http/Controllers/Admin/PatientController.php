<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of registered patients with optional search and appointment count.
     */
    public function index(Request $request)
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

        $patients = User::where('role', 'patient')
            ->withCount('appointments')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.patients.index', compact('patients', 'search'));
    }

    /**
     * Remove the specified patient account.
     */
    public function destroy(User $patient)
    {
        if ($patient->role !== 'patient') {
            abort(403, 'Unauthorized action.');
        }

        $patientName = $patient->name;
        $patient->delete();

        return redirect()
            ->route('admin.patients.index')
            ->with('success', "Patient record for [{$patientName}] was removed successfully.");
    }
}

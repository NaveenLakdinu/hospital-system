<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NurseController extends Controller
{
    /**
     * Display a listing of all nurses.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $nurses = User::where('role', 'nurse')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.nurses.index', compact('nurses', 'search'));
    }

    /**
     * Show the form for onboarding a new nurse.
     */
    public function create()
    {
        return view('admin.nurses.create');
    }

    /**
     * Store a newly created nurse in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => 'nurse',
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.nurses.index')
            ->with('success', "Nurse onboarded successfully! Login Email: {$validated['email']}");
    }
}

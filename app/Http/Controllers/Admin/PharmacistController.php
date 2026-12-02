<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PharmacistController extends Controller
{
    /**
     * Display a listing of all pharmacists.
     */
    public function index(Request $request)
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

        $pharmacists = User::where('role', 'pharmacist')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pharmacists.index', compact('pharmacists', 'search'));
    }

    /**
     * Show the form for onboarding a new pharmacist.
     */
    public function create()
    {
        return view('admin.pharmacists.create');
    }

    /**
     * Show the form for editing the specified pharmacist.
     */
    public function edit(User $pharmacist)
    {
        if ($pharmacist->role !== 'pharmacist') {
            abort(404);
        }

        return view('admin.pharmacists.edit', compact('pharmacist'));
    }

    /**
     * Store a newly created pharmacist in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim($request->email)),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => 'pharmacist',
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.pharmacists.index')
            ->with('success', "Pharmacist onboarded successfully! Login Email: {$validated['email']}");
    }

    /**
     * Update the specified pharmacist account and optionally reset password.
     */
    public function update(Request $request, User $pharmacist)
    {
        if ($pharmacist->role !== 'pharmacist') {
            abort(404);
        }

        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $pharmacist->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $pharmacist->update($updateData);

        return redirect()
            ->route('admin.pharmacists.index')
            ->with('success', "Pharmacist [{$pharmacist->name}] details updated successfully.");
    }

    /**
     * Remove the specified pharmacist account.
     */
    public function destroy(User $pharmacist)
    {
        if ($pharmacist->role !== 'pharmacist') {
            abort(403);
        }

        $pharmacist->delete();

        return redirect()
            ->route('admin.pharmacists.index')
            ->with('success', 'Pharmacist account removed successfully.');
    }

}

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
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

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

    /**
     * Show the form for editing the specified nurse.
     */
    public function edit(User $nurse)
    {
        if ($nurse->role !== 'nurse') {
            abort(404);
        }

        return view('admin.nurses.edit', compact('nurse'));
    }

    /**
     * Update the specified nurse account and optionally reset password.
     */
    public function update(Request $request, User $nurse)
    {
        if ($nurse->role !== 'nurse') {
            abort(404);
        }

        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $nurse->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $nurse->update($updateData);

        return redirect()
            ->route('admin.nurses.index')
            ->with('success', "Nurse [{$nurse->name}] details updated successfully.");
    }

    /**
     * Remove the specified nurse account.
     */
    public function destroy(User $nurse)
    {
        if ($nurse->role !== 'nurse') {
            abort(403);
        }

        $nurse->delete();

        return redirect()
            ->route('admin.nurses.index')
            ->with('success', 'Nurse account removed successfully.');
    }
}

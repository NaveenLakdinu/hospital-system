<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Display the nurse triage portal, vitals queue, and approved patients.
     */
    public function index(Request $request)
    {
        $nurse = Auth::user();
        $avatarUrl = null;
        if ($nurse->avatar && filter_var($nurse->avatar, FILTER_VALIDATE_URL)) {
            $avatarUrl = $nurse->avatarUrl();
        } elseif ($nurse->avatar && Storage::disk('public')->exists($nurse->avatar)) {
            $path = implode('/', array_map('rawurlencode', explode('/', $nurse->avatar)));
            $avatarUrl = $request->getBasePath().'/storage/'.$path;
        }
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

        // 1. Pending Nurse Check-in Queue (awaiting vitals)
        $pendingAppointments = Appointment::with(['patient', 'doctor.user', 'vitalSign', 'approvedBy'])
            ->pendingNurse()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('token_number', 'like', "%{$search}%")
                      ->orWhere('appointment_number', 'like', "%{$search}%")
                      ->orWhereHas('patient', function ($pq) use ($search) {
                          $pq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('appointment_date', 'asc')
            ->orderBy('token_number', 'asc')
            ->get();

        // 2. Approved & Forwarded to Doctor Queue (vitals completed)
        $approvedAppointments = Appointment::with(['patient', 'doctor.user', 'vitalSign', 'approvedBy'])
            ->readyForDoctor()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('token_number', 'like', "%{$search}%")
                      ->orWhere('appointment_number', 'like', "%{$search}%")
                      ->orWhereHas('patient', function ($pq) use ($search) {
                          $pq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->latest('nurse_approved_at')
            ->get();

        // KPI Counts
        $pendingCount = Appointment::pendingNurse()->count();
        $approvedCount = Appointment::readyForDoctor()->count();
        $totalToday = Appointment::whereDate('appointment_date', Carbon::today())->count();

        // Backwards compatibility for existing views
        $todayAppointments = $pendingAppointments;
        $waitingCount = $pendingCount;
        $completedCount = $approvedCount;

        return view('nurse.profile', compact(
            'nurse',
            'avatarUrl',
            'pendingAppointments',
            'approvedAppointments',
            'pendingCount',
            'approvedCount',
            'totalToday',
            'search',
            'todayAppointments',
            'waitingCount',
            'completedCount'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => strtolower(trim($email))]);
        }

        $attributes = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($user)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $directory = 'avatars/nurses/'.$user->id;
        $avatar = $request->file('avatar');
        unset($attributes['avatar']);
        $path = $avatar?->store($directory, 'public');

        if ($avatar && ! $path) {
            throw ValidationException::withMessages(['avatar' => 'The photo could not be saved. Please try again.']);
        }

        try {
            $previous = DB::transaction(function () use ($user, $attributes, $path) {
                $nurse = User::where('role', 'nurse')->lockForUpdate()->findOrFail($user->id);
                $previous = $nurse->avatar;

                $nurse->fill($attributes);
                if ($nurse->isDirty('email')) {
                    $nurse->email_verified_at = null;
                }
                if ($path) {
                    $nurse->avatar = $path;
                }

                $nurse->save();

                return $previous;
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        if ($path && $previous && str_starts_with($previous, $directory.'/')
            && preg_match('/^[a-zA-Z0-9]{40}\.(?:jpg|jpeg|png|webp)$/D', substr($previous, strlen($directory) + 1))
            && ! User::where('avatar', $previous)->exists()) {
            Storage::disk('public')->delete($previous);
        }

        return redirect()->route('nurse.profile')->with('success', 'Profile updated successfully.');
    }
}

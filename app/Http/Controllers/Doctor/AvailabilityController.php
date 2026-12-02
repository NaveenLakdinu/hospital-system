<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    public function edit(Request $request): View
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $schedules = $doctor->schedules()
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->get()
            ->groupBy('day_of_week');

        return view('doctor.availability', ['days' => DoctorSchedule::DAYS, 'schedules' => $schedules]);
    }

    public function update(Request $request): RedirectResponse
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $days = DoctorSchedule::DAYS;
        $rules = [
            'schedule' => ['required', 'array:'.implode(',', $days)],
        ];

        foreach ($days as $day) {
            $field = "schedule.$day";
            $rules[$field] = ['required', 'array:enabled,start_time,end_time'];
            $rules["$field.enabled"] = ['required', 'boolean'];
            $rules["$field.start_time"] = ["exclude_unless:$field.enabled,1", 'required', 'date_format:H:i,H:i:s'];
            $rules["$field.end_time"] = ["exclude_unless:$field.enabled,1", 'required', 'date_format:H:i,H:i:s', "after:$field.start_time"];
        }

        $validated = $request->validate($rules, [
            'schedule.*.start_time.required' => 'Enter a start time for this available day.',
            'schedule.*.end_time.required' => 'Enter an end time for this available day.',
            'schedule.*.end_time.after' => 'End time must be later than start time.',
        ]);

        DB::transaction(function () use ($doctor, $validated) {
            $lockedDoctor = $doctor->newQuery()->lockForUpdate()->findOrFail($doctor->id);

            foreach ($validated['schedule'] as $day => $hours) {
                $daySchedules = $lockedDoctor->schedules()->where('day_of_week', $day);

                if (! $hours['enabled']) {
                    $daySchedules->where('is_active', true)->update(['is_active' => false]);

                    continue;
                }

                $schedule = $daySchedules->orderByDesc('is_active')->orderBy('id')->first();
                $attributes = [
                    'start_time' => $hours['start_time'],
                    'end_time' => $hours['end_time'],
                    'is_active' => true,
                ];

                if ($schedule) {
                    $schedule->update($attributes);
                } else {
                    $lockedDoctor->schedules()->create(['day_of_week' => $day] + $attributes);
                }
            }
        }, 3);

        return redirect()->route('doctor.availability.edit')->with('success', 'Working hours saved.');
    }
}

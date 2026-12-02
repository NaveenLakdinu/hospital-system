<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Working Hours | Doctor Portal</title>
    <link rel="stylesheet" href="{{ asset('css/staff-portal.css') }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f7fa; color: #182236; font: 15px Arial, sans-serif; }
        .hours-page { max-width: 900px; padding: 28px; margin: 0 auto; }
        .hours-page h1 { margin: 0 0 8px; }
        .hours-page p { line-height: 1.5; }
        .hours-card { background: #fff; border: 1px solid #e8edf1; border-radius: 18px; padding: 22px; }
        .hours-row {
            display: grid; grid-template-columns: minmax(135px, 1fr) repeat(2, minmax(105px, 1fr));
            gap: 12px; align-items: start; margin: 0; padding: 14px 0; border: 0; border-bottom: 1px solid #e8edf1;
        }
        .hours-day { display: flex; align-items: center; gap: 8px; padding-top: 23px; font-weight: 700; }
        .hours-day input { accent-color: #0a9368; }
        .hours-time { display: block; margin-bottom: 5px; color: #475569; font-size: 13px; }
        .hours-row input[type="time"] { width: 100%; padding: 8px; border-radius: 8px; border: 1px solid #cbd5e1; font: inherit; }
        .hours-row input:disabled { background: #f5f7fa; opacity: .75; }
        .hours-error { color: #b91c1c; font-size: 13px; }
        .hours-success { background: #e7f8f2; color: #087553; border-radius: 12px; padding: 12px; }
        .hours-note { grid-column: 1 / -1; margin: 0; color: #475569; font-size: 13px; }
        .hours-submit { margin-top: 18px; border: 0; border-radius: 10px; padding: 11px 16px; background: #087553; color: #fff; font: 700 14px Arial, sans-serif; cursor: pointer; }
        @container staff-dashboard (max-width: 540px) {
            .hours-page { padding: 16px; }
            .hours-card { padding: 14px; }
            .hours-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hours-day { grid-column: 1 / -1; padding-top: 0; }
        }
    </style>
</head>
<body>
<div class="staff-portal">
    <x-staff-sidebar portal="doctor" />
    <div class="staff-dashboard-content">
        <main class="hours-page">
            <h1>Working Hours</h1>
            <p>Set the weekly hours patients can book with you. Existing appointments keep their scheduled times.</p>

            @if (session('success'))
                <p role="status" class="hours-success">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <p role="alert" class="hours-error">Review the working hours below and try again.</p>
            @endif

            <form class="hours-card" method="POST" action="{{ route('doctor.availability.update') }}" id="working-hours">
                @csrf
                @method('PUT')

                @foreach ($days as $day)
                    @php
                        $daySchedules = $schedules->get($day, collect());
                        $schedule = $daySchedules->first();
                        $field = 'schedule.'.$day;
                        $enabled = in_array(old($field.'.enabled', $schedule?->is_active ? '1' : '0'), [true, 1, '1'], true);
                        $startTime = old($field.'.start_time', $schedule?->start_time);
                        $endTime = old($field.'.end_time', $schedule?->end_time);
                        $additionalSessions = max(0, $daySchedules->where('is_active', true)->count() - 1);
                    @endphp
                    <fieldset class="hours-row" aria-label="{{ $day }}">
                        <label class="hours-day">
                            <input type="hidden" name="schedule[{{ $day }}][enabled]" value="0">
                            <input type="checkbox" name="schedule[{{ $day }}][enabled]" value="1" @checked($enabled)>
                            {{ $day }}
                        </label>
                        <div>
                            <label class="hours-time" for="start-{{ $day }}">Start time</label>
                            <input type="time" step="1" id="start-{{ $day }}" name="schedule[{{ $day }}][start_time]" value="{{ is_string($startTime) ? $startTime : '' }}">
                            @error($field.'.start_time')
                                <p class="hours-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="hours-time" for="end-{{ $day }}">End time</label>
                            <input type="time" step="1" id="end-{{ $day }}" name="schedule[{{ $day }}][end_time]" value="{{ is_string($endTime) ? $endTime : '' }}">
                            @error($field.'.end_time')
                                <p class="hours-error">{{ $message }}</p>
                            @enderror
                        </div>
                        @if ($additionalSessions)
                            <p class="hours-note">Additional existing sessions stay active while this day is enabled. Turning off the day disables all its sessions.</p>
                        @endif
                    </fieldset>
                @endforeach

                <button class="hours-submit" type="submit">Save Working Hours</button>
            </form>
        </main>
    </div>
</div>
<script>
    document.querySelectorAll('#working-hours fieldset').forEach(row => {
        const available = row.querySelector('input[type="checkbox"]');
        const times = row.querySelectorAll('input[type="time"]');
        const syncTimes = () => times.forEach(time => {
            time.disabled = !available.checked;
            time.required = available.checked;
        });

        syncTimes();
        available.addEventListener('change', syncTimes);
    });
</script>
</body>
</html>

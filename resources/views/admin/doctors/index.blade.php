<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors — Admin Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

    {{-- Top Bar --}}
    <header class="bg-white border-b border-slate-200 px-6 py-4 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-600 to-sky-400 flex items-center justify-center text-white font-bold text-sm">FC</a>
                <div>
                    <h1 class="font-display font-bold text-base text-slate-900 leading-tight">Doctor Management</h1>
                    <p class="text-[11px] text-slate-400">Family Care Medical Center &amp; Pharmacy</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 px-3 py-2 rounded-lg hover:bg-slate-50 transition-colors">
                    ← Back to Dashboard
                </a>
                <a href="{{ route('admin.doctors.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center gap-1.5">
                    <span>+</span> Onboard New Doctor
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        {{-- Success Banner --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Doctors Table Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-lg text-slate-900">Registered Medical Officers</h2>
                    <p class="text-xs text-slate-500 mt-0.5">List of verified clinic practitioners and active consultation profiles.</p>
                </div>
                <span class="text-xs font-semibold bg-slate-100 text-slate-700 px-3 py-1 rounded-full">
                    Total: {{ $doctors->total() }} Doctors
                </span>
            </div>

            {{-- Search Bar --}}
            <div class="p-4 bg-slate-50/50 border-b border-slate-100">
                <form method="GET" action="{{ route('admin.doctors.index') }}" class="flex items-center gap-3">
                    <div class="relative flex-1 max-w-md">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search doctors by name, email, or specialization..."
                               class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition-all">
                        Search
                    </button>
                    @if(!empty($search))
                        <a href="{{ route('admin.doctors.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 bg-white border border-slate-200 rounded-xl transition-all">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/75 border-b border-slate-150 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Doctor Name</th>
                            <th class="px-6 py-3.5">Specialization</th>
                            <th class="px-6 py-3.5">SLMC License &amp; Degrees</th>
                            <th class="px-6 py-3.5">Room</th>
                            <th class="px-6 py-3.5">Consultation Fee</th>
                            <th class="px-6 py-3.5">Weekly Sessions</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($doctors as $doctor)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-sky-400 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-sm">
                                            {{ strtoupper(substr($doctor->user?->name ?? 'D', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-900 block text-sm">{{ $doctor->user?->name }}</span>
                                            <span class="text-[11px] text-slate-400 block font-mono">{{ $doctor->user?->email }}</span>
                                            @if($doctor->user)
                                                <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full mt-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Login Active ({{ $doctor->user->role }})
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full mt-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> No Login Linked
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-0.5 rounded-full">
                                        {{ $doctor->specialization }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800 block">{{ $doctor->license_number }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ $doctor->qualification }}</span>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ $doctor->room_number ?? 'Consultation' }}
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    LKR {{ number_format($doctor->consultation_fee, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1 max-w-xs">
                                        @forelse ($doctor->schedules as $sched)
                                            <span class="text-[10px] bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-medium">
                                                {{ substr($sched->day_of_week, 0, 3) }}
                                            </span>
                                        @empty
                                            <span class="text-[11px] text-slate-400 italic">No slots set</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.doctors.destroy', $doctor->id) }}" onsubmit="return confirm('Are you sure you want to remove {{ $doctor->user?->name }}? This will permanently delete their account.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-xs">
                                    @if(!empty($search))
                                        No doctors found matching "{{ $search }}". <a href="{{ route('admin.doctors.index') }}" class="text-emerald-600 font-semibold underline">Clear filter</a>.
                                    @else
                                        No doctors registered yet. Click <a href="{{ route('admin.doctors.create') }}" class="text-emerald-600 font-semibold underline">here</a> to onboard your first medical officer.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($doctors->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $doctors->links() }}
                </div>
            @endif
        </div>
    </main>

</body>
</html>

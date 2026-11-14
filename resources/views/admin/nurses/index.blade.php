<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Nurses — Admin Portal</title>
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
                    <h1 class="font-display font-bold text-base text-slate-900 leading-tight">Nursing Staff Management</h1>
                    <p class="text-[11px] text-slate-400">Family Care Medical Center &amp; Clinical Support</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 px-3 py-2 rounded-lg hover:bg-slate-50 transition-colors">
                    ← Back to Dashboard
                </a>
                <a href="{{ route('admin.nurses.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center gap-1.5">
                    <span>+</span> Onboard New Nurse
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        {{-- Nurses Table Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-lg text-slate-900">Registered Nursing Officers</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Clinical staff managing patient preparation, vitals, and walk-in triage.</p>
                </div>
                <span class="text-xs font-semibold bg-slate-100 text-slate-700 px-3 py-1 rounded-full">
                    Total: {{ $nurses->total() }} Staff Members
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/75 border-b border-slate-150 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Nurse Name</th>
                            <th class="px-6 py-3.5">Email (Login ID)</th>
                            <th class="px-6 py-3.5">Role</th>
                            <th class="px-6 py-3.5">Date Onboarded</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($nurses as $nurse)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900 block text-sm">{{ $nurse->name }}</span>
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-600">
                                    {{ $nurse->email }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-slate-700">{{ ucfirst($nurse->role) }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $nurse->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-slate-400">Actions</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>

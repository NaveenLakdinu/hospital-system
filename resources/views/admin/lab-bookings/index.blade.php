<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Test Bookings Management — Admin Portal</title>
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
                <a href="{{ route('admin.dashboard') }}" class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-600 to-sky-400 flex items-center justify-center text-white font-bold text-sm shadow-sm shadow-emerald-500/20">FC</a>
                <div>
                    <h1 class="font-display font-bold text-base text-slate-900 leading-tight">Lab Test Bookings Management</h1>
                    <p class="text-[11px] text-slate-400">Family Care Medical Center &amp; Clinical Pathology</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 px-3 py-2 rounded-lg hover:bg-slate-50 transition-colors">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            {{-- Total Bookings --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-lg">
                    🧪
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Bookings</p>
                    <h3 class="font-display font-bold text-2xl text-slate-800">{{ $totalCount }}</h3>
                </div>
            </div>

            {{-- Pending --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center font-bold text-lg">
                    ⏳
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider">Pending Action</p>
                    <h3 class="font-display font-bold text-2xl text-slate-800">{{ $pendingCount }}</h3>
                </div>
            </div>

            {{-- Sample Collected --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center font-bold text-lg">
                    🩸
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-purple-600 uppercase tracking-wider">Sample Collected</p>
                    <h3 class="font-display font-bold text-2xl text-slate-800">{{ $sampleCollectedCount }}</h3>
                </div>
            </div>

            {{-- Completed --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center font-bold text-lg">
                    ✅
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider">Completed Tests</p>
                    <h3 class="font-display font-bold text-2xl text-slate-800">{{ $completedCount }}</h3>
                </div>
            </div>
        </div>

        {{-- Search & Filters Bar --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6">
            <form method="GET" action="{{ route('admin.lab-bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                {{-- Search --}}
                <div class="sm:col-span-5">
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Patient or Test</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Patient name, email, test name or ref..."
                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                </div>

                {{-- Status Filter --}}
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        <option value="all">All Statuses</option>
                        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Confirmed" {{ request('status') === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="Sample Collected" {{ request('status') === 'Sample Collected' ? 'selected' : '' }}>Sample Collected</option>
                        <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                {{-- Date Filter --}}
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Booking Date</label>
                    <input type="date" name="date" value="{{ request('date') }}"
                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                </div>

                {{-- Submit & Reset --}}
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2 rounded-xl shadow-sm transition-all">
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'status', 'date']))
                        <a href="{{ route('admin.lab-bookings.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Bookings Table Container (Populated in next step) --}}
        <div id="bookings-table-container"></div>
    </main>
</body>
</html>

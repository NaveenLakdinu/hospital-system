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
        @if ($errors->any())
            <p role="alert">{{ $errors->first() }}</p>
        @endif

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

        {{-- Bookings Table Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-lg text-slate-900">Lab Test Bookings Queue</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Live diagnostic testing and sample tracking across pathology departments.</p>
                </div>
                <span class="text-xs font-semibold bg-slate-100 text-slate-700 px-3 py-1 rounded-full">
                    Total: {{ $bookings->total() }} Bookings
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/75 border-b border-slate-150 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Reference No</th>
                            <th class="px-6 py-3.5">Patient Details</th>
                            <th class="px-6 py-3.5">Test Details</th>
                            <th class="px-6 py-3.5">Booking Date</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Staff Notes</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($bookings as $booking)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                {{-- Reference --}}
                                <td class="px-6 py-4 align-top">
                                    <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded text-[11px]">{{ $booking->reference_no }}</span>
                                    <p class="text-[10px] text-slate-400 mt-1">Booked: {{ $booking->created_at?->format('M d, Y') ?? 'N/A' }}</p>
                                </td>

                                {{-- Patient --}}
                                <td class="px-6 py-4 align-top">
                                    <div class="font-semibold text-slate-800">{{ $booking->user?->name ?? 'Unknown Patient' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $booking->user?->email ?? 'No email' }}</div>
                                    @if ($booking->user?->phone)
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $booking->user->phone }}</div>
                                    @endif
                                </td>

                                {{-- Test Details --}}
                                <td class="px-6 py-4 align-top">
                                    <div class="font-semibold text-slate-800">{{ $booking->test_name }}</div>
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-sky-50 text-sky-700 border border-sky-100 rounded text-[10px] font-medium">
                                        {{ $booking->category }}
                                    </span>
                                </td>

                                {{-- Booking Date --}}
                                <td class="px-6 py-4 align-top">
                                    <div class="font-medium text-slate-700">{{ $booking->booking_date?->format('M d, Y') ?? 'N/A' }}</div>
                                    @if ($booking->completed_at)
                                        <div class="text-[10px] text-emerald-600 font-medium mt-0.5">Done: {{ $booking->completed_at->format('M d, H:i') }}</div>
                                    @endif
                                </td>

                                {{-- Status Badge --}}
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $booking->status_badge_class }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>

                                {{-- Staff Notes --}}
                                <td class="px-6 py-4 align-top max-w-xs">
                                    @if ($booking->staff_notes)
                                        <p class="text-[11px] text-slate-600 line-clamp-2" title="{{ $booking->staff_notes }}">
                                            {{ $booking->staff_notes }}
                                        </p>
                                    @else
                                        <span class="text-slate-300 text-[11px] italic">— No notes —</span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4 align-top text-right" id="action-cell-{{ $booking->id }}">
                                    <div x-data="{ openModal: false }" class="flex items-center justify-end gap-2">
                                        <!-- Quick Update Button -->
                                        <button @click="openModal = true" class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors border border-emerald-200">
                                            Update
                                        </button>

                                        <!-- Delete Form -->
                                        <form action="{{ route('admin.lab-bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete lab booking #{{ $booking->reference_no }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Delete Booking">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>

                                        <!-- Modal for Status and Staff Notes Update -->
                                        <div x-show="openModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
                                            <div @click.away="openModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100 text-left">
                                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                                                    <div>
                                                        <h3 class="font-display font-bold text-slate-800 text-base">Update Lab Booking</h3>
                                                        <p class="text-xs text-slate-400 mt-0.5 font-mono">#{{ $booking->reference_no }} — {{ $booking->test_name }}</p>
                                                    </div>
                                                    <button type="button" @click="openModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                                                </div>

                                                <form action="{{ route('admin.lab-bookings.update-status', $booking->id) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    @method('PATCH')

                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Status</label>
                                                        <select name="status" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                                                            @foreach ($booking->allowedStatuses() as $status)
                                                                <option value="{{ $status }}" @selected($booking->status === $status)>{{ $status }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Staff Notes / Lab Remarks</label>
                                                        <textarea name="staff_notes" rows="3" placeholder="Enter clinical notes, collection remarks, or result summary..." class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">{{ old('staff_notes', $booking->staff_notes) }}</textarea>
                                                    </div>

                                                    @if ($booking->status === 'Sample Collected')
                                                        <label class="block text-xs font-semibold text-slate-600">Result for patient and doctor
                                                            <textarea name="result" rows="3" maxlength="10000" class="w-full text-xs rounded-xl border border-slate-200 p-2.5"></textarea>
                                                        </label>
                                                    @endif

                                                    <div class="flex items-center justify-end gap-2 pt-2">
                                                        <button type="button" @click="openModal = false" class="px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                                                            Cancel
                                                        </button>
                                                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-colors">
                                                            Save Changes
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center text-lg mb-3">
                                        🧪
                                    </div>
                                    <h4 class="font-semibold text-slate-700 text-sm">No Lab Test Bookings Found</h4>
                                    <p class="text-xs text-slate-400 mt-1">There are no laboratory bookings matching the specified query.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </main>
</body>
</html>

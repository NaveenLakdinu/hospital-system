<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurse Lab Station &amp; Specimen Collection</title>

    <style>
        * { box-sizing: border-box; }

        :root {
            --primary: #0a9368;
            --primary-dark: #087553;
            --primary-soft: #e9f8f3;
            --blue: #2589c8;
            --blue-soft: #eef6ff;
            --purple: #7c3aed;
            --purple-soft: #f5f3ff;
            --amber: #d97706;
            --amber-soft: #fffbeb;
            --red: #dc3545;
            --red-soft: #fef2f2;
            --text: #182236;
            --muted: #758197;
            --border: #e6edf1;
            --bg: #f5f7fa;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, #dcfaf0 0%, transparent 26%),
                radial-gradient(circle at top right, #edf4ff 0%, transparent 28%),
                var(--bg);
        }

        .page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .topbar {
            background: rgba(255,255,255,.96);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px 22px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,.02);
        }

        .title {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 12px;
            border: 1px solid #ccebdd;
            background: #effaf5;
            color: var(--primary);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            transition: .2s ease;
        }

        .back-btn:hover {
            background: var(--primary);
            color: white;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* Filter Tabs */
        .tabs-container {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid var(--border);
            background: white;
            color: var(--muted);
            transition: .2s ease;
        }

        .tab-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .tab-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .tab-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            background: rgba(0,0,0,.08);
        }

        .tab-btn.active .tab-badge {
            background: rgba(255,255,255,.25);
            color: white;
        }

        /* Search & Filter Bar */
        .card {
            background: rgba(255,255,255,.98);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,.03);
            margin-bottom: 22px;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .input-group {
            flex: 1;
            min-width: 220px;
        }

        .search-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            font-size: 13px;
            outline: none;
        }

        .search-input:focus {
            border-color: var(--primary);
        }

        .btn-filter {
            padding: 10px 18px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-reset {
            padding: 10px 16px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        th {
            background: #f8fafc;
            padding: 12px 14px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: top;
        }

        tr:hover td {
            background: #fbfdfe;
        }

        .badge-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-pending { background: var(--amber-soft); color: var(--amber); border: 1px solid #fde68a; }
        .badge-confirmed { background: var(--blue-soft); color: var(--blue); border: 1px solid #bfdbfe; }
        .badge-sample_collected { background: var(--purple-soft); color: var(--purple); border: 1px solid #ddd6fe; }
        .badge-completed { background: var(--primary-soft); color: var(--primary-dark); border: 1px solid #bbf7d0; }
        .badge-cancelled { background: var(--red-soft); color: var(--red); border: 1px solid #fecaca; }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
        }

        /* Action Buttons */
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: .15s ease;
        }

        .action-sample {
            background: var(--purple-soft);
            color: var(--purple);
            border-color: #ddd6fe;
        }
        .action-sample:hover {
            background: var(--purple);
            color: white;
        }

        .action-complete {
            background: var(--primary-soft);
            color: var(--primary-dark);
            border-color: #bbf7d0;
        }
        .action-complete:hover {
            background: var(--primary);
            color: white;
        }

        .action-notes {
            background: #f1f5f9;
            color: #334155;
            border-color: #cbd5e1;
        }
        .action-notes:hover {
            background: #e2e8f0;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/staff-portal.css') }}">
</head>
<body>
<x-staff-portal portal="nurse">
    <div class="page">
        {{-- Top Bar --}}
        <div class="topbar">
            <div>
                <h1 class="title">Nurse Lab Station &amp; Specimen Collection</h1>
                <div class="subtitle">Family Care Medical Center — Triage Diagnostics &amp; Sample Processing</div>
            </div>
            <a href="{{ route('nurse.dashboard') }}" class="back-btn">
                ← Nurse Dashboard
            </a>
        </div>

        {{-- Flash Alert --}}
        @if ($errors->any())
            <p role="alert">{{ $errors->first() }}</p>
        @endif

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Quick Status Filter Tabs --}}
        @php
            $currentStatus = request('status', 'all');
        @endphp
        <div class="tabs-container">
            <a href="{{ route('nurse.lab-bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}"
               class="tab-btn {{ $currentStatus === 'all' ? 'active' : '' }}">
                All Bookings
                <span class="tab-badge">{{ $totalCount }}</span>
            </a>
            <a href="{{ route('nurse.lab-bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Pending'])) }}"
               class="tab-btn {{ $currentStatus === 'Pending' ? 'active' : '' }}">
                Pending
                <span class="tab-badge">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('nurse.lab-bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Sample Collected'])) }}"
               class="tab-btn {{ $currentStatus === 'Sample Collected' ? 'active' : '' }}">
                Sample Collected
                <span class="tab-badge">{{ $sampleCollectedCount }}</span>
            </a>
            <a href="{{ route('nurse.lab-bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Completed'])) }}"
               class="tab-btn {{ $currentStatus === 'Completed' ? 'active' : '' }}">
                Completed
                <span class="tab-badge">{{ $completedCount }}</span>
            </a>
        </div>

        {{-- Search & Date Filter Bar --}}
        <div class="card" style="padding: 16px 20px;">
            <form method="GET" action="{{ route('nurse.lab-bookings.index') }}" class="filter-form">
                <input type="hidden" name="status" value="{{ $currentStatus }}">

                <div class="input-group">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search patient name, email, ref # or test..." class="search-input">
                </div>

                <div style="min-width: 170px;">
                    <input type="date" name="date" value="{{ request('date') }}" class="search-input">
                </div>

                <button type="submit" class="btn-filter">Filter Queue</button>
                @if (request()->hasAny(['search', 'date']) || $currentStatus !== 'all')
                    <a href="{{ route('nurse.lab-bookings.index') }}" class="btn-reset">Reset</a>
                @endif
            </form>
        </div>

        {{-- Bookings Table --}}
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Ref No</th>
                            <th>Patient Information</th>
                            <th>Diagnostic Test</th>
                            <th>Scheduled Date</th>
                            <th>Status</th>
                            <th>Staff Notes</th>
                            <th style="text-align: right;">Nurse Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            @php
                                $badgeClass = match ($booking->status) {
                                    'Pending' => 'badge-pending',
                                    'Confirmed' => 'badge-confirmed',
                                    'Sample Collected' => 'badge-sample_collected',
                                    'Completed' => 'badge-completed',
                                    'Cancelled' => 'badge-cancelled',
                                    default => 'badge-confirmed'
                                };
                            @endphp
                            <tr>
                                <td>
                                    <strong style="font-family: monospace; font-size: 12px; color: #1e293b; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $booking->reference_no }}</strong>
                                    <div style="font-size: 11px; color: var(--muted); margin-top: 4px;">{{ $booking->created_at?->format('M d') }}</div>
                                </td>
                                <td>
                                    <strong>{{ $booking->user?->name ?? 'Walk-In Patient' }}</strong>
                                    <div style="font-size: 11px; color: var(--muted);">{{ $booking->user?->email }}</div>
                                    @if ($booking->user?->phone)
                                        <div style="font-size: 11px; color: #475569;">{{ $booking->user->phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $booking->test_name }}</strong>
                                    <div><span style="font-size: 10px; background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-weight: 600;">{{ $booking->category }}</span></div>
                                </td>
                                <td>
                                    {{ $booking->booking_date?->format('M d, Y') }}
                                    @if ($booking->completed_at)
                                        <div style="font-size: 11px; color: var(--primary); font-weight: 600; margin-top: 2px;">Done: {{ $booking->completed_at->format('M d, H:i') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $badgeClass }}">{{ $booking->status }}</span>
                                </td>
                                <td style="max-width: 180px;">
                                    @if ($booking->staff_notes)
                                        <div style="font-size: 11px; color: #334155; line-height: 1.4;">{{ $booking->staff_notes }}</div>
                                    @else
                                        <span style="color: #cbd5e1; font-style: italic; font-size: 11px;">None</span>
                                    @endif
                                </td>
                                <td style="text-align: right;" id="nurse-actions-{{ $booking->id }}">
                                    <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                        @if ($booking->status === 'Pending' || $booking->status === 'Confirmed')
                                            <form action="{{ route('nurse.lab-bookings.update-status', $booking->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Sample Collected">
                                                <button type="submit" class="action-btn action-sample" title="Mark specimen collected">
                                                    🩸 Sample Collected
                                                </button>
                                            </form>
                                        @elseif ($booking->status === 'Sample Collected')
                                            <form action="{{ route('nurse.lab-bookings.update-status', $booking->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Completed">
                                                @if ($booking->consultation_id)
                                                    <label style="display:block;font-size:12px;">
                                                        Result for patient and doctor
                                                        <textarea name="result" rows="2" maxlength="10000" required></textarea>
                                                    </label>
                                                @endif
                                                <button type="submit" class="action-btn action-complete" title="Mark test completed">
                                                    ✅ Mark Completed
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Add / Edit Notes --}}
                                        <details style="display: inline-block; position: relative; text-align: left;">
                                            <summary class="action-btn action-notes" style="list-style: none; cursor: pointer;" title="Add/Edit Staff Notes">
                                                📝 Notes
                                            </summary>
                                            <div style="position: absolute; right: 0; top: 100%; margin-top: 6px; width: 280px; background: white; border: 1px solid #cbd5e1; border-radius: 12px; padding: 12px; box-shadow: 0 10px 25px rgba(0,0,0,.15); z-index: 20;">
                                                <form action="{{ route('nurse.lab-bookings.update-status', $booking->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $booking->status }}">
                                                    <div style="font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 6px;">Notes for #{{ $booking->reference_no }}</div>
                                                    <textarea name="staff_notes" rows="2" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px; font-size: 12px; margin-bottom: 8px; outline: none; resize: vertical;" placeholder="Enter lab or collection remarks...">{{ $booking->staff_notes }}</textarea>
                                                    <div style="text-align: right;">
                                                        <button type="submit" style="background: var(--primary); color: white; border: none; border-radius: 8px; padding: 6px 12px; font-size: 11px; font-weight: 700; cursor: pointer;">Save Notes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </details>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div style="font-size: 28px; margin-bottom: 8px;">🧪</div>
                                        <div style="font-weight: 700; font-size: 14px;">No Lab Bookings in this Queue</div>
                                        <div style="font-size: 12px; margin-top: 4px;">There are no patient lab requests matching this filter.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div style="padding: 14px 20px; border-top: 1px solid var(--border); background: #fafbfc;">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-staff-portal>
</body>
</html>

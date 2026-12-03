<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Clinic Settings &amp; Configuration · Family Care CAMS</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }

        @keyframes blob1 {
            0%,100% { transform:translate(0,0) scale(1); }
            33%     { transform:translate(45px,-35px) scale(1.08); }
            66%     { transform:translate(-25px,40px) scale(.93); }
        }
        @keyframes blob2 {
            0%,100% { transform:translate(0,0) scale(1); }
            33%     { transform:translate(-38px,28px) scale(.96); }
            66%     { transform:translate(32px,-38px) scale(1.07); }
        }
        @keyframes blob3 {
            0%,100% { transform:translate(0,0) scale(1); }
            50%     { transform:translate(-30px,-20px) scale(1.06); }
        }
        .blob1 { animation: blob1 24s ease-in-out infinite; }
        .blob2 { animation: blob2 28s ease-in-out infinite; }
        .blob3 { animation: blob3 20s ease-in-out infinite; }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(16px); }
            to   { opacity:1; transform:translateY(0);    }
        }
        .fade-up { animation: fadeUp .5s cubic-bezier(.4,0,.2,1) both; }

        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.05), 0 4px 12px -2px rgba(15, 23, 42, 0.03);
        }

        .topbar-glass {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 4px 20px rgba(148, 163, 184, 0.12);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/25 to-sky-50/30 min-h-screen text-slate-800 antialiased overflow-x-hidden"
      x-data="{
          activeTab: (new URLSearchParams(window.location.search).get('tab')) || '{{ request('tab', 'general') }}',
          setTab(tab) {
              this.activeTab = tab;
              const url = new URL(window.location);
              url.searchParams.set('tab', tab);
              window.history.replaceState({}, '', url);
          },
          specialtyModal: false,
          editingSpecialty: { id: null, name: '', description: '', is_active: true },
          editSpecialty(item) {
              this.editingSpecialty = { ...item };
              this.specialtyModal = true;
          },
          specialtyUpdateUrl() {
              return '{{ route('admin.specialties.update', ':id') }}'.replace(':id', this.editingSpecialty.id || '');
          }
      }">

    {{-- Background Ambient Blobs --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob1 absolute -top-40 -right-40 w-[550px] h-[550px] rounded-full bg-gradient-to-br from-emerald-200/35 to-teal-100/30 blur-3xl"></div>
        <div class="blob2 absolute top-1/3 -left-36 w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-sky-200/30 to-blue-100/25 blur-3xl"></div>
        <div class="blob3 absolute -bottom-40 right-1/4 w-[600px] h-[600px] rounded-full bg-gradient-to-tl from-teal-100/35 to-emerald-200/25 blur-3xl"></div>
    </div>

    <div class="relative z-10 flex flex-col min-h-screen">
        {{-- Sticky Top Header Bar --}}
        <header class="sticky top-0 z-30 px-4 sm:px-6 lg:px-8 pt-4 pb-2">
            <div class="max-w-7xl mx-auto topbar-glass rounded-2xl px-5 h-[68px] flex items-center justify-between gap-4">
                {{-- Left: Clinic Brand & Title --}}
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group" title="Return to Dashboard">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-md shadow-emerald-500/25 group-hover:scale-105 transition-transform duration-200">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-jakarta font-extrabold text-base text-slate-900 tracking-tight">Family Care</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wide uppercase bg-emerald-100 text-emerald-800">CAMS</span>
                            </div>
                            <p class="text-xs font-semibold text-slate-500">Clinic Settings &amp; Configuration</p>
                        </div>
                    </a>
                </div>

                {{-- Right: Actions (Back to Dashboard + Profile Chip + Sign Out) --}}
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 bg-white/80 border border-slate-200/80 hover:bg-white hover:text-emerald-700 hover:border-emerald-300 hover:shadow-sm transition-all duration-200">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline">Back to Dashboard</span>
                        <span class="sm:hidden">Dashboard</span>
                    </a>

                    @auth
                        <a href="{{ route('admin.profile.edit') }}"
                           class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50/90 border border-slate-200/80 hover:bg-emerald-50 hover:border-emerald-300 transition-all text-xs font-medium text-slate-700"
                           title="Administrator Profile">
                            <span class="w-6 h-6 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-bold flex items-center justify-center text-[10px] shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="font-semibold text-slate-800">{{ Str::limit(Auth::user()->name, 14) }}</span>
                        </a>
                    @endauth

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold text-rose-600 bg-rose-50/80 border border-rose-200/60 hover:bg-rose-100/80 hover:border-rose-300 hover:text-rose-700 transition-all duration-200"
                                title="Sign out">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden sm:inline">Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- App Content Container --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

            {{-- Flash Success Alert Banner --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-800 shadow-sm fade-up">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-emerald-500/30">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-sm">Settings Saved Successfully</p>
                            <p class="text-xs text-emerald-700">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-emerald-600 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100/50 transition-colors" title="Dismiss">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Summary Metrics Strip (4 Cards) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 fade-up">
                {{-- 1. Clinic Operating Status --}}
                <div class="glass-card rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Clinic Status</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ ($settings['allow_online_booking'] ?? '1') === '1' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' }}"></span>
                            <h3 class="font-jakarta font-bold text-lg text-slate-800">
                                {{ ($settings['allow_online_booking'] ?? '1') === '1' ? 'Online & Open' : 'Bookings Paused' }}
                            </h3>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500 truncate">
                            {{ $settings['opening_time'] ?? '08:00' }} – {{ $settings['closing_time'] ?? '20:00' }} daily
                        </p>
                    </div>
                    <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-emerald-500/25">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                </div>

                {{-- 2. Active Specialties --}}
                <div class="glass-card rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Medical Specialties</p>
                        <h3 class="mt-1 font-jakarta font-extrabold text-2xl text-slate-800">
                            {{ $specialties->where('is_active', true)->count() }}
                            <span class="text-xs font-medium text-slate-400 font-normal">/ {{ $specialties->count() }} active</span>
                        </h3>
                        <p class="mt-1 text-[11px] text-slate-500">Configured departments</p>
                    </div>
                    <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-teal-500/25">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-3-3v6m-7 4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                </div>

                {{-- 3. Available Rooms --}}
                <div class="glass-card rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Consultation Rooms</p>
                        <h3 class="mt-1 font-jakarta font-extrabold text-2xl text-slate-800">
                            {{ $rooms->where('is_available', true)->count() }}
                            <span class="text-xs font-medium text-slate-400 font-normal">/ {{ $rooms->count() }} ready</span>
                        </h3>
                        <p class="mt-1 text-[11px] text-slate-500">Examination suites &amp; desks</p>
                    </div>
                    <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-sky-500/25">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    </span>
                </div>

                {{-- 4. Advance Booking Window --}}
                <div class="glass-card rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Booking Window</p>
                        <h3 class="mt-1 font-jakarta font-extrabold text-2xl text-slate-800">
                            {{ $settings['advance_booking_days'] ?? '7' }}
                            <span class="text-xs font-medium text-slate-400 font-normal">Days</span>
                        </h3>
                        <p class="mt-1 text-[11px] text-slate-500">Advance schedule horizon</p>
                    </div>
                    <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-violet-500/25">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
            </div>

            {{-- Validation Error Summary Banner --}}
            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="p-4 rounded-2xl bg-rose-50/90 border border-rose-200 text-rose-800 shadow-sm fade-up">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-rose-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-rose-500/30">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-sm">Please correct the following errors:</p>
                                <ul class="mt-1 list-disc list-inside text-xs text-rose-700 space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button @click="show = false" class="text-rose-600 hover:text-rose-900 p-1 rounded-lg hover:bg-rose-100/50 transition-colors" title="Dismiss">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            {{-- Interactive Alpine.js Tab Navigation Bar --}}
            <div class="glass-card rounded-2xl p-2 fade-up">
                <nav class="flex flex-wrap sm:flex-nowrap items-center gap-1.5" aria-label="Settings Tabs">
                    {{-- Tab 1: General Info --}}
                    <button type="button"
                            @click="setTab('general')"
                            :class="activeTab === 'general'
                                ? 'bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-md shadow-emerald-600/25 font-bold'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-semibold'"
                            class="flex-1 min-w-[140px] px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2.5 transition-all duration-200">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>General Info</span>
                    </button>

                    {{-- Tab 2: Departments & Specialties --}}
                    <button type="button"
                            @click="setTab('specialties')"
                            :class="activeTab === 'specialties'
                                ? 'bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-md shadow-emerald-600/25 font-bold'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-semibold'"
                            class="flex-1 min-w-[140px] px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2.5 transition-all duration-200">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 12h6m-3-3v6m-7 4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Specialties</span>
                        <span :class="activeTab === 'specialties' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                              class="text-[11px] font-bold px-2 py-0.5 rounded-full">
                            {{ $specialties->count() }}
                        </span>
                    </button>

                    {{-- Tab 3: Consultation Rooms --}}
                    <button type="button"
                            @click="setTab('rooms')"
                            :class="activeTab === 'rooms'
                                ? 'bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-md shadow-emerald-600/25 font-bold'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-semibold'"
                            class="flex-1 min-w-[140px] px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2.5 transition-all duration-200">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                        </svg>
                        <span>Consultation Rooms</span>
                        <span :class="activeTab === 'rooms' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                              class="text-[11px] font-bold px-2 py-0.5 rounded-full">
                            {{ $rooms->count() }}
                        </span>
                    </button>

                    {{-- Tab 4: System Rules & Notices --}}
                    <button type="button"
                            @click="setTab('rules')"
                            :class="activeTab === 'rules'
                                ? 'bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-md shadow-emerald-600/25 font-bold'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-semibold'"
                            class="flex-1 min-w-[140px] px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2.5 transition-all duration-200">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        <span>Rules &amp; Notices</span>
                    </button>
                </nav>
            </div>

            {{-- TAB PANELS --}}
            {{-- TAB 1: General Info --}}
            <div x-show="activeTab === 'general'" x-cloak class="space-y-6 fade-up">
                <form method="POST" action="{{ route('admin.settings.general') }}" class="glass-card rounded-2xl p-6 sm:p-8 space-y-6">
                    @csrf

                    <div class="flex items-center justify-between pb-5 border-b border-slate-200/80">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </span>
                            <div>
                                <h3 class="font-jakarta font-bold text-lg text-slate-800">Clinic Profile &amp; Operating Hours</h3>
                                <p class="text-xs text-slate-500">Essential contact, legal, and operational schedule details</p>
                            </div>
                        </div>

                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 shadow-md shadow-emerald-600/25 transition-all">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Save General Info</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Clinic Name --}}
                        <div class="space-y-1.5">
                            <label for="clinic_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Clinic Name <span class="text-rose-500">*</span></label>
                            <input type="text"
                                   id="clinic_name"
                                   name="clinic_name"
                                   value="{{ old('clinic_name', $settings['clinic_name'] ?? 'Family Care Medical Center') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            @error('clinic_name')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Clinic Email --}}
                        <div class="space-y-1.5">
                            <label for="clinic_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Official Email <span class="text-rose-500">*</span></label>
                            <input type="email"
                                   id="clinic_email"
                                   name="clinic_email"
                                   value="{{ old('clinic_email', $settings['clinic_email'] ?? 'info@familycare.lk') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            @error('clinic_email')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Clinic Phone --}}
                        <div class="space-y-1.5">
                            <label for="clinic_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Telephone / Hotline <span class="text-rose-500">*</span></label>
                            <input type="text"
                                   id="clinic_phone"
                                   name="clinic_phone"
                                   value="{{ old('clinic_phone', $settings['clinic_phone'] ?? '+94 37 227 1234') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            @error('clinic_phone')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Physical Address --}}
                        <div class="space-y-1.5">
                            <label for="clinic_address" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Clinic Address (Yapahuwa) <span class="text-rose-500">*</span></label>
                            <input type="text"
                                   id="clinic_address"
                                   name="clinic_address"
                                   value="{{ old('clinic_address', $settings['clinic_address'] ?? 'Main Street, Maho Road, Yapahuwa, Kurunegala, Sri Lanka') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            @error('clinic_address')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Opening Time --}}
                        <div class="space-y-1.5">
                            <label for="opening_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Daily Opening Time <span class="text-rose-500">*</span></label>
                            <input type="text"
                                   id="opening_time"
                                   name="opening_time"
                                   placeholder="08:00"
                                   value="{{ old('opening_time', $settings['opening_time'] ?? '08:00') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            @error('opening_time')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Closing Time --}}
                        <div class="space-y-1.5">
                            <label for="closing_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Daily Closing Time <span class="text-rose-500">*</span></label>
                            <input type="text"
                                   id="closing_time"
                                   name="closing_time"
                                   placeholder="20:00"
                                   value="{{ old('closing_time', $settings['closing_time'] ?? '20:00') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            @error('closing_time')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Default Consultation Fee --}}
                        <div class="space-y-1.5">
                            <label for="default_consultation_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Default Consultation Fee (LKR) <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">LKR</span>
                                <input type="number"
                                       id="default_consultation_fee"
                                       name="default_consultation_fee"
                                       step="50"
                                       min="0"
                                       value="{{ old('default_consultation_fee', $settings['default_consultation_fee'] ?? '1500') }}"
                                       required
                                       class="w-full pl-12 pr-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            </div>
                            <p class="text-[11px] text-slate-500">Base baseline fee applied when onboarding general practitioners</p>
                            @error('default_consultation_fee')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Max Tokens Per Session --}}
                        <div class="space-y-1.5">
                            <label for="max_tokens_per_session" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Max Tokens / Patient Cap Per Session <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="number"
                                       id="max_tokens_per_session"
                                       name="max_tokens_per_session"
                                       min="1"
                                       max="200"
                                       value="{{ old('max_tokens_per_session', $settings['max_tokens_per_session'] ?? '25') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            </div>
                            <p class="text-[11px] text-slate-500">Maximum queue slots allocated per doctor consultation shift</p>
                            @error('max_tokens_per_session')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>

            {{-- TAB 2: Departments & Specialties --}}
            <div x-show="activeTab === 'specialties'" x-cloak class="space-y-6 fade-up">
                {{-- Add Specialty Form Card --}}
                <div class="glass-card rounded-2xl p-6 sm:p-7">
                    <div class="flex items-center gap-3 pb-5 border-b border-slate-200/80 mb-6">
                        <span class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </span>
                        <div>
                            <h3 class="font-jakarta font-bold text-lg text-slate-800">Add New Medical Specialty</h3>
                            <p class="text-xs text-slate-500">Configure medical departments and clinical services offered at Family Care</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.specialties.store') }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div class="space-y-1.5 md:col-span-1">
                                <label for="specialty_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Specialty Name <span class="text-rose-500">*</span></label>
                                <input type="text"
                                       id="specialty_name"
                                       name="name"
                                       placeholder="e.g. Dermatologist"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            </div>

                            <div class="space-y-1.5 md:col-span-2">
                                <label for="specialty_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Clinical Scope / Description</label>
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <input type="text"
                                           id="specialty_description"
                                           name="description"
                                           placeholder="Brief scope of practice, conditions treated, or clinical focus..."
                                           class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">

                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 shadow-md shadow-teal-600/25 transition-all whitespace-nowrap">
                                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        <span>Create Specialty</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Specialties Directory Table/Cards --}}
                <div class="glass-card rounded-2xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            </span>
                            <div>
                                <h4 class="font-jakarta font-bold text-base text-slate-800">Configured Medical Specialties</h4>
                                <p class="text-xs text-slate-500">{{ $specialties->count() }} departments registered in the system</p>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-700">
                            <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                                <tr>
                                    <th class="px-6 py-3.5">Specialty</th>
                                    <th class="px-6 py-3.5">Slug</th>
                                    <th class="px-6 py-3.5">Description</th>
                                    <th class="px-6 py-3.5 text-center">Status</th>
                                    <th class="px-6 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse($specialties as $specialty)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 font-bold flex items-center justify-center text-xs">
                                                    {{ strtoupper(substr($specialty->name, 0, 1)) }}
                                                </span>
                                                <span class="font-bold text-slate-900">{{ $specialty->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 rounded-md text-[11px] font-mono bg-slate-100 text-slate-600">
                                                {{ $specialty->slug }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-500 max-w-xs truncate" title="{{ $specialty->description }}">
                                            {{ $specialty->description ?: '—' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($specialty->is_active)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                {{-- Toggle Active Status --}}
                                                <form method="POST" action="{{ route('admin.specialties.toggle', $specialty) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="p-1.5 rounded-lg text-xs font-semibold transition-colors {{ $specialty->is_active ? 'text-amber-600 hover:bg-amber-50 hover:text-amber-700' : 'text-emerald-600 hover:bg-emerald-50 hover:text-emerald-700' }}"
                                                            title="{{ $specialty->is_active ? 'Deactivate specialty' : 'Activate specialty' }}">
                                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                                    </button>
                                                </form>

                                                {{-- Edit Trigger (Wired in step 33) --}}
                                                <button type="button"
                                                        @click="editSpecialty({{ json_encode($specialty) }})"
                                                        class="p-1.5 rounded-lg text-sky-600 hover:bg-sky-50 hover:text-sky-700 transition-colors"
                                                        title="Edit specialty details">
                                                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                </button>

                                                {{-- Delete Specialty --}}
                                                <form method="POST" action="{{ route('admin.specialties.destroy', $specialty) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete \'{{ $specialty->name }}\'?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition-colors"
                                                            title="Delete specialty">
                                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                            <p class="text-sm">No medical specialties configured yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Edit Specialty Alpine.js Modal --}}
                <div x-show="specialtyModal"
                     x-cloak
                     class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
                     role="dialog"
                     aria-modal="true">
                    {{-- Backdrop --}}
                    <div x-show="specialtyModal"
                         x-transition.opacity.duration.250ms
                         @click="specialtyModal = false"
                         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

                    {{-- Modal Dialog --}}
                    <div x-show="specialtyModal"
                         x-transition:enter="transition ease-out duration-250"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="relative w-full max-w-lg glass-card rounded-2xl p-6 sm:p-7 shadow-2xl z-10 space-y-5">

                        <div class="flex items-center justify-between pb-4 border-b border-slate-200/80">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold">
                                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </span>
                                <div>
                                    <h4 class="font-jakarta font-bold text-base text-slate-800">Edit Medical Specialty</h4>
                                    <p class="text-xs text-slate-500">Update specialty title, clinical description &amp; status</p>
                                </div>
                            </div>
                            <button type="button" @click="specialtyModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form method="POST" :action="specialtyUpdateUrl()" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Specialty Name <span class="text-rose-500">*</span></label>
                                <input type="text"
                                       name="name"
                                       x-model="editingSpecialty.name"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Clinical Scope / Description</label>
                                <textarea name="description"
                                          x-model="editingSpecialty.description"
                                          rows="3"
                                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all"></textarea>
                            </div>

                            <div class="flex items-center gap-3 pt-1">
                                <input type="checkbox"
                                       id="edit_is_active"
                                       name="is_active"
                                       value="1"
                                       :checked="editingSpecialty.is_active"
                                       class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                                <label for="edit_is_active" class="text-xs font-semibold text-slate-700 cursor-pointer">
                                    Specialty is Active for Doctor Scheduling &amp; Appointments
                                </label>
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                                <button type="button"
                                        @click="specialtyModal = false"
                                        class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 shadow-md shadow-teal-600/25 transition-all">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- TAB 3: Consultation Rooms --}}
            <div x-show="activeTab === 'rooms'" x-cloak class="space-y-6 fade-up">
                {{-- Add Consultation Room Card --}}
                <div class="glass-card rounded-2xl p-6 sm:p-7">
                    <div class="flex items-center gap-3 pb-5 border-b border-slate-200/80 mb-6">
                        <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </span>
                        <div>
                            <h3 class="font-jakarta font-bold text-lg text-slate-800">Add Consultation Room</h3>
                            <p class="text-xs text-slate-500">Register examination suites, doctor rooms, and treatment desks</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.rooms.store') }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div class="space-y-1.5">
                                <label for="room_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Room Code / Number <span class="text-rose-500">*</span></label>
                                <input type="text"
                                       id="room_number"
                                       name="room_number"
                                       placeholder="e.g. Room 04"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            </div>

                            <div class="space-y-1.5">
                                <label for="room_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Room Name / Purpose <span class="text-rose-500">*</span></label>
                                <input type="text"
                                       id="room_name"
                                       name="name"
                                       placeholder="e.g. Cardiology Examination Suite"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">
                            </div>

                            <div class="space-y-1.5">
                                <label for="room_floor" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Floor / Wing</label>
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <input type="text"
                                           id="room_floor"
                                           name="floor"
                                           placeholder="e.g. Ground Floor"
                                           class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-sm font-medium text-slate-800 transition-all">

                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-700 hover:to-blue-800 shadow-md shadow-sky-600/25 transition-all whitespace-nowrap">
                                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        <span>Add Room</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Consultation Rooms Directory Table/Cards --}}
                <div class="glass-card rounded-2xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                            </span>
                            <div>
                                <h4 class="font-jakarta font-bold text-base text-slate-800">Clinic Consultation Rooms &amp; Desks</h4>
                                <p class="text-xs text-slate-500">{{ $rooms->count() }} physical spaces configured across clinic floors</p>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-700">
                            <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                                <tr>
                                    <th class="px-6 py-3.5">Room Code</th>
                                    <th class="px-6 py-3.5">Name / Purpose</th>
                                    <th class="px-6 py-3.5">Floor / Wing</th>
                                    <th class="px-6 py-3.5 text-center">Availability</th>
                                    <th class="px-6 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse($rooms as $room)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-extrabold bg-sky-50 text-sky-800 border border-sky-200">
                                                {{ $room->room_number }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-slate-900">
                                            {{ $room->name }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-500">
                                            <span class="inline-flex items-center gap-1">
                                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                                {{ $room->floor ?: 'Ground Floor' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($room->is_available)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Ready
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Maintenance
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                {{-- Toggle Availability --}}
                                                <form method="POST" action="{{ route('admin.rooms.toggle', $room) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="p-1.5 rounded-lg text-xs font-semibold transition-colors {{ $room->is_available ? 'text-amber-600 hover:bg-amber-50 hover:text-amber-700' : 'text-emerald-600 hover:bg-emerald-50 hover:text-emerald-700' }}"
                                                            title="{{ $room->is_available ? 'Mark under maintenance' : 'Mark as ready/available' }}">
                                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                                    </button>
                                                </form>

                                                {{-- Remove Room --}}
                                                <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Remove consultation room \'{{ $room->room_number }}\'?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition-colors"
                                                            title="Remove room">
                                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                            <p class="text-sm">No consultation rooms registered yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 4: System Rules & Notices --}}
            <div x-show="activeTab === 'rules'" x-cloak class="space-y-6 fade-up">
                {{-- System Feature Toggles & Booking Rules Card --}}
                <form method="POST" action="{{ route('admin.settings.rules') }}" class="glass-card rounded-2xl p-6 sm:p-8 space-y-6">
                    @csrf

                    <div class="flex items-center justify-between pb-5 border-b border-slate-200/80">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            </span>
                            <div>
                                <h3 class="font-jakarta font-bold text-lg text-slate-800">System Feature Toggles &amp; Booking Rules</h3>
                                <p class="text-xs text-slate-500">Enable or pause patient-facing capabilities across the portal</p>
                            </div>
                        </div>

                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-violet-600 to-indigo-700 hover:from-violet-700 hover:to-indigo-800 shadow-md shadow-violet-600/25 transition-all">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Save Rules</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Toggle 1: Online Booking --}}
                        <div class="p-5 rounded-2xl bg-white/70 border border-slate-200/80 flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <span class="font-bold text-sm text-slate-800 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ ($settings['allow_online_booking'] ?? '1') === '1' ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                    Patient Online Booking
                                </span>
                                <p class="text-xs text-slate-500">Allow patients and visitors to book doctor consultations online through the portal.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                                <input type="checkbox"
                                       name="allow_online_booking"
                                       value="1"
                                       {{ ($settings['allow_online_booking'] ?? '1') === '1' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            </label>
                        </div>

                        {{-- Toggle 2: Patient Registration --}}
                        <div class="p-5 rounded-2xl bg-white/70 border border-slate-200/80 flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <span class="font-bold text-sm text-slate-800 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ ($settings['allow_patient_registration'] ?? '1') === '1' ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                    Public Self-Registration
                                </span>
                                <p class="text-xs text-slate-500">Permit new patients to create accounts directly without front-desk manual onboarding.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                                <input type="checkbox"
                                       name="allow_patient_registration"
                                       value="1"
                                       {{ ($settings['allow_patient_registration'] ?? '1') === '1' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            </label>
                        </div>

                        {{-- Toggle 3: AI Chatbot --}}
                        <div class="p-5 rounded-2xl bg-white/70 border border-slate-200/80 flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <span class="font-bold text-sm text-slate-800 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ ($settings['allow_ai_chatbot'] ?? '1') === '1' ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                    AI Health Chatbot
                                </span>
                                <p class="text-xs text-slate-500">Enable the MediCare24 AI health assistant widget across public and patient views.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                                <input type="checkbox"
                                       name="allow_ai_chatbot"
                                       value="1"
                                       {{ ($settings['allow_ai_chatbot'] ?? '1') === '1' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            </label>
                        </div>

                        {{-- Booking Horizon Days --}}
                        <div class="p-5 rounded-2xl bg-white/70 border border-slate-200/80 flex flex-col justify-between gap-3">
                            <div>
                                <label for="advance_booking_days" class="block font-bold text-sm text-slate-800">Advance Booking Horizon (Days)</label>
                                <p class="text-xs text-slate-500 mt-0.5">How many days in advance patients may reserve doctor appointment slots.</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <input type="number"
                                       id="advance_booking_days"
                                       name="advance_booking_days"
                                       min="1"
                                       max="90"
                                       value="{{ old('advance_booking_days', $settings['advance_booking_days'] ?? '7') }}"
                                       required
                                       class="w-32 px-4 py-2 rounded-xl border border-slate-200/90 bg-white focus:ring-2 focus:ring-violet-500/30 focus:border-violet-500 text-sm font-bold text-slate-800">
                                <span class="text-xs font-semibold text-slate-500">Days allowed in advance</span>
                            </div>
                            @error('advance_booking_days')
                                <p class="text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>

                {{-- Clinic Holiday / Announcement Notice Form Card --}}
                <form method="POST" action="{{ route('admin.settings.announcement') }}" class="glass-card rounded-2xl p-6 sm:p-8 space-y-6">
                    @csrf

                    <div class="flex items-center justify-between pb-5 border-b border-slate-200/80">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </span>
                            <div>
                                <h3 class="font-jakarta font-bold text-lg text-slate-800">Clinic Holiday &amp; Emergency Notice Banner</h3>
                                <p class="text-xs text-slate-500">Broadcast important schedule changes, special Poya day hours, or alerts to all visitors</p>
                            </div>
                        </div>

                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 shadow-md shadow-amber-500/25 transition-all">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Save Announcement</span>
                        </button>
                    </div>

                    <div class="space-y-5">
                        {{-- Toggle Enable/Disable --}}
                        <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200/70 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center flex-shrink-0">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </span>
                                <div>
                                    <p class="font-bold text-sm text-amber-900">Broadcast Banner Status</p>
                                    <p class="text-xs text-amber-700">Display or hide the banner on the homepage and patient portal.</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
                                <input type="checkbox"
                                       name="announcement_enabled"
                                       value="1"
                                       {{ ($settings['announcement_enabled'] ?? '0') === '1' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                            </label>
                        </div>

                        {{-- Announcement Message Input --}}
                        <div class="space-y-1.5">
                            <label for="announcement_message" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Announcement / Notice Message</label>
                            <textarea id="announcement_message"
                                      name="announcement_message"
                                      rows="3"
                                      placeholder="Notice: Clinic will operate on special holiday hours this Poya Day (8:00 AM - 1:00 PM). Emergency services remain open."
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200/90 bg-white/90 focus:bg-white focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 text-sm font-medium text-slate-800 transition-all">{{ old('announcement_message', $settings['announcement_message'] ?? '') }}</textarea>
                            @error('announcement_message')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Live Preview Box --}}
                        <div class="space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Notice Banner Preview</p>
                            <div class="p-4 rounded-xl bg-gradient-to-r from-amber-500/10 via-amber-500/15 to-amber-500/10 border border-amber-300/60 flex items-center gap-3 text-amber-900">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping flex-shrink-0"></span>
                                <p class="text-xs font-semibold leading-relaxed">
                                    {{ $settings['announcement_message'] ?? 'Notice: Clinic will operate on special holiday hours this Poya Day (8:00 AM - 1:00 PM). Emergency services remain open.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <footer class="pt-6 pb-4 border-t border-slate-200/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Family Care Medical Center (Yapahuwa) · System Version 2.4.0</span>
                </div>
                <div class="flex items-center gap-4">
                    <span>CAMS Clinic Settings &amp; Resource Management</span>
                    <a href="{{ route('admin.dashboard') }}" class="text-emerald-700 hover:text-emerald-800 font-semibold transition-colors">
                        Return to Dashboard &rarr;
                    </a>
                </div>
            </footer>
        </main>
    </div>

</body>
</html>

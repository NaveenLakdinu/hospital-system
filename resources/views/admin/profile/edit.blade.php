<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator Profile · Family Care CAMS</title>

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
<body class="min-h-screen bg-slate-50 antialiased overflow-x-hidden selection:bg-emerald-500 selection:text-white"
      x-data="{
          mobileNav: false,
          activeTab: 'general'
      }">

    {{-- Background Animated Blobs --}}
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="blob1 absolute -top-44 -left-36 w-[600px] h-[600px] rounded-full bg-emerald-300/20 blur-3xl"></div>
        <div class="blob2 absolute top-1/2 -right-44 w-[520px] h-[520px] rounded-full bg-sky-300/15 blur-3xl"></div>
        <div class="blob3 absolute -bottom-48 left-1/3 w-[450px] h-[450px] rounded-full bg-violet-300/10 blur-3xl"></div>
    </div>

    {{-- Main Container Wrapper --}}
    <div class="relative z-10 min-h-screen flex flex-col">
        {{-- Sticky Top Header Bar --}}
        <header class="sticky top-0 z-30 px-4 sm:px-6 lg:px-8 pt-4 pb-2">
            <div class="max-w-7xl mx-auto topbar-glass rounded-2xl px-5 h-[68px] flex items-center justify-between gap-4">
                {{-- Left: Clinic Brand & Title --}}
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group" title="Return to Dashboard">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-md shadow-emerald-500/25 group-hover:scale-105 transition-transform duration-200">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-jakarta font-extrabold text-base text-slate-900 tracking-tight">Family Care</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wide uppercase bg-emerald-100 text-emerald-800">CAMS</span>
                            </div>
                            <p class="text-xs font-semibold text-slate-500">Administrator Profile</p>
                        </div>
                    </a>
                </div>

                {{-- Right: Actions (Back to Dashboard + Sign Out) --}}
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 bg-white/80 border border-slate-200/80 hover:bg-white hover:text-emerald-700 hover:border-emerald-300 hover:shadow-sm transition-all duration-200">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Back to Dashboard</span>
                    </a>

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

        {{-- Main Page Body --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            {{-- Flash Alert Banners --}}
            @if(session('status') === 'profile_updated')
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-emerald-500/30">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-sm">Profile Details Updated</p>
                            <p class="text-xs text-emerald-700">Your personal and contact details have been successfully saved.</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-emerald-600 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100/50 transition-colors">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('status') === 'password_updated')
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-emerald-500/30">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-sm">Security Credentials Updated</p>
                            <p class="text-xs text-emerald-700">Your password was securely updated, and your current session has been refreshed.</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-emerald-600 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100/50 transition-colors">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('status') === 'avatar_updated')
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="flex items-center justify-between p-4 rounded-2xl bg-sky-50/90 border border-sky-200 text-sky-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-sky-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-sky-500/30">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-sm">Avatar Photo Updated</p>
                            <p class="text-xs text-sky-700">Your administrator profile avatar has been stored and updated.</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-sky-600 hover:text-sky-900 p-1 rounded-lg hover:bg-sky-100/50 transition-colors">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('status') === 'avatar_removed')
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="flex items-center justify-between p-4 rounded-2xl bg-slate-100/90 border border-slate-200 text-slate-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-slate-500 text-white flex items-center justify-center flex-shrink-0">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-sm">Avatar Removed</p>
                            <p class="text-xs text-slate-600">Your profile photo has been cleared and reverted to default initials.</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-slate-600 hover:text-slate-900 p-1 rounded-lg hover:bg-slate-200/50 transition-colors">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                     class="p-4 rounded-2xl bg-rose-50/90 border border-rose-200 text-rose-800 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-rose-500/30">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-sm">Please correct the errors below</p>
                                <ul class="mt-1 list-disc list-inside text-xs text-rose-700 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button @click="show = false" class="text-rose-600 hover:text-rose-900 p-1 rounded-lg hover:bg-rose-100/50 transition-colors">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            {{-- ═══ PROFILE HERO BANNER CARD ═══════════════════════════════ --}}
            <section class="glass-card rounded-3xl overflow-hidden border border-white/80 shadow-xl shadow-slate-200/50">
                {{-- Decorative Gradient Cover --}}
                <div class="h-44 sm:h-52 w-full bg-gradient-to-r from-emerald-600 via-teal-600 to-sky-600 relative overflow-hidden">
                    {{-- Ambient backdrop circles --}}
                    <div class="absolute -top-12 -left-12 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
                    <div class="absolute top-4 right-10 w-72 h-72 rounded-full bg-sky-300/20 blur-3xl pointer-events-none"></div>
                    <div class="absolute bottom-0 inset-x-0 h-16 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>

                    {{-- Super Admin Top Right Pill --}}
                    <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-extrabold tracking-wider uppercase bg-white/90 text-emerald-800 shadow-lg backdrop-blur-md border border-white/60">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            SUPER ADMIN PRIVILEGES
                        </span>
                    </div>
                </div>

                {{-- Hero Information Row --}}
                <div class="px-6 pb-6 pt-0 relative">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 -mt-16 sm:-mt-20">
                        {{-- Left: Avatar container & Admin Meta --}}
                        <div class="flex flex-col sm:flex-row items-center sm:items-end gap-5 text-center sm:text-left">
                            {{-- Avatar Container with Interactive Upload & Delete --}}
                            <div id="hero-avatar-container" class="relative group" x-data="{ uploading: false }">
                                <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-3xl p-1 bg-white shadow-xl shadow-slate-300/40 border-2 border-white relative overflow-hidden">
                                    @if($user->avatarUrl())
                                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-full h-full object-cover rounded-[22px]">
                                    @else
                                        <div class="w-full h-full rounded-[22px] bg-gradient-to-br from-emerald-500 to-sky-600 flex items-center justify-center text-white text-3xl font-extrabold font-jakarta select-none">
                                            {{ collect(explode(' ', trim($user->name)))->take(2)->map(fn($p) => mb_substr($p, 0, 1))->implode('') }}
                                        </div>
                                    @endif

                                    {{-- Hover Upload Overlay --}}
                                    <label for="admin-avatar-input"
                                           class="absolute inset-1 rounded-[22px] bg-black/40 backdrop-blur-xs text-white opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center cursor-pointer gap-1">
                                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-[10px] font-bold tracking-wide uppercase">Change</span>
                                    </label>
                                </div>

                                {{-- Hidden Upload Form --}}
                                <form id="avatar-form" action="{{ route('admin.profile.avatar') }}" method="POST" enctype="multipart/form-data" class="hidden">
                                    @csrf
                                    <input type="file" id="admin-avatar-input" name="avatar" accept="image/*"
                                           class="hidden"
                                           onchange="if(this.files[0]) { this.form.submit(); }">
                                </form>

                                {{-- Quick Avatar Actions (Upload badge & Delete if present) --}}
                                <div class="absolute -bottom-2 -right-2 flex items-center gap-1">
                                    <button type="button" onclick="document.getElementById('admin-avatar-input').click()"
                                            class="w-8 h-8 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center shadow-md shadow-emerald-600/30 border-2 border-white transition-transform hover:scale-110"
                                            title="Upload profile photo">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    </button>

                                    @if($user->avatar)
                                        <form action="{{ route('admin.profile.avatar.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to remove your profile photo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-full bg-rose-500 hover:bg-rose-600 text-white flex items-center justify-center shadow-md shadow-rose-500/30 border-2 border-white transition-transform hover:scale-110"
                                                    title="Remove avatar photo">
                                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- Admin Details --}}
                            <div class="space-y-1.5 pb-1">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-jakarta tracking-tight">
                                        {{ $user->name }}
                                    </h1>
                                    <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        Administrator
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium flex items-center justify-center sm:justify-start gap-2">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span>{{ $user->email }}</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-emerald-700 font-semibold">{{ $user->department ?? 'Clinic Administration' }}</span>
                                </p>
                            </div>
                        </div>

                        {{-- Right: System Metadata Badges --}}
                        <div class="flex flex-wrap items-center justify-center md:justify-end gap-3 text-xs text-slate-600 pb-1">
                            {{-- Member Since --}}
                            <div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-2">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Member Since</span>
                                    <span class="font-semibold text-slate-700">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Initial Setup' }}</span>
                                </div>
                            </div>

                            {{-- Last Login Timestamp --}}
                            <div class="px-3.5 py-2 rounded-2xl bg-emerald-50/70 border border-emerald-200/60 flex items-center gap-2">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-emerald-600"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-emerald-600 block tracking-wider">Last Login</span>
                                    <span class="font-semibold text-emerald-900">
                                        {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Active session' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══ 4-COLUMN SYSTEM OVERSIGHT SUMMARY STRIP ═════════════════ --}}
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Doctors Oversight Card --}}
                <div class="glass-card rounded-2xl p-5 border border-white/80 hover:border-emerald-200 transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <span class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-all duration-200 shadow-xs">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Medical</span>
                    </div>
                    <div class="mt-3">
                        <p class="text-2xl font-extrabold text-slate-800 font-jakarta">{{ $totalDoctors ?? 0 }}</p>
                        <p class="text-xs font-semibold text-slate-500">Doctors Overseen</p>
                    </div>
                </div>

                {{-- Nurses Oversight Card --}}
                <div class="glass-card rounded-2xl p-5 border border-white/80 hover:border-sky-200 transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <span class="w-11 h-11 rounded-xl bg-sky-500/10 text-sky-600 flex items-center justify-center group-hover:bg-sky-500 group-hover:text-white transition-all duration-200 shadow-xs">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </span>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-600 bg-sky-50 px-2 py-0.5 rounded-md">Nursing</span>
                    </div>
                    <div class="mt-3">
                        <p class="text-2xl font-extrabold text-slate-800 font-jakarta">{{ $totalNurses ?? 0 }}</p>
                        <p class="text-xs font-semibold text-slate-500">Nurses Overseen</p>
                    </div>
                </div>

                {{-- Pharmacists Oversight Card --}}
                <div class="glass-card rounded-2xl p-5 border border-white/80 hover:border-amber-200 transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <span class="w-11 h-11 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-all duration-200 shadow-xs">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                        </span>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-amber-600 bg-amber-50 px-2 py-0.5 rounded-md">Pharmacy</span>
                    </div>
                    <div class="mt-3">
                        <p class="text-2xl font-extrabold text-slate-800 font-jakarta">{{ $totalPharmacists ?? 0 }}</p>
                        <p class="text-xs font-semibold text-slate-500">Pharmacists Overseen</p>
                    </div>
                </div>

                {{-- Patients Oversight Card --}}
                <div class="glass-card rounded-2xl p-5 border border-white/80 hover:border-violet-200 transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <span class="w-11 h-11 rounded-xl bg-violet-500/10 text-violet-600 flex items-center justify-center group-hover:bg-violet-500 group-hover:text-white transition-all duration-200 shadow-xs">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </span>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-violet-600 bg-violet-50 px-2 py-0.5 rounded-md">Patients</span>
                    </div>
                    <div class="mt-3">
                        <p class="text-2xl font-extrabold text-slate-800 font-jakarta">{{ $totalPatients ?? 0 }}</p>
                        <p class="text-xs font-semibold text-slate-500">Registered Patients</p>
                    </div>
                </div>
            </section>

            {{-- ═══ 2-COLUMN MAIN CONTENT GRID ═══════════════════════════════ --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Left Column: Profile & Security Forms (col-span-12 lg:col-span-8) --}}
                <div class="lg:col-span-8 space-y-6">
                    {{-- Personal & Contact Information Card --}}
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/80 shadow-lg">
                        <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-slate-800 font-jakarta">Personal & Contact Details</h2>
                                <p class="text-xs text-slate-500">Update your official administrative profile information and clinic contacts.</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.profile.update') }}" method="POST" class="mt-6 space-y-5">
                            @csrf
                            @method('PATCH')

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                {{-- Full Name --}}
                                <div>
                                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Full Name <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name"
                                           value="{{ old('name', $user->name) }}" required
                                           class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                                    @error('name')
                                        <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Email Address --}}
                                <div>
                                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Email Address <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email"
                                           value="{{ old('email', $user->email) }}" required
                                           class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                                    @error('email')
                                        <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Phone Number --}}
                                <div>
                                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Official Contact Phone
                                    </label>
                                    <input type="text" id="phone" name="phone"
                                           value="{{ old('phone', $user->phone) }}" placeholder="+94 77 123 4567"
                                           class="w-full px-4 py-2.5 rounded-xl border @error('phone') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                                    @error('phone')
                                        <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Department --}}
                                <div>
                                    <label for="department" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Assigned Department
                                    </label>
                                    <input type="text" id="department" name="department"
                                           value="{{ old('department', $user->department) }}" placeholder="Clinic Operations / IT"
                                           class="w-full px-4 py-2.5 rounded-xl border @error('department') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                                    @error('department')
                                        <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Bio --}}
                            <div>
                                <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Administrative Bio & Responsibilities
                                </label>
                                <textarea id="bio" name="bio" rows="3"
                                          placeholder="Share administrative role scope, clinic oversight areas, or office hours..."
                                          class="w-full px-4 py-2.5 rounded-xl border @error('bio') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Form Actions --}}
                            <div class="flex items-center justify-end pt-2">
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md shadow-emerald-600/25 transition-all duration-200">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Save Profile Details</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Security & Change Password Form Card --}}
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/80 shadow-lg">
                        <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
                            <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-slate-800 font-jakarta">Security & Password Management</h2>
                                <p class="text-xs text-slate-500">Ensure your administrative access credentials remain guarded with robust password standards.</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.profile.password') }}" method="POST" class="mt-6 space-y-5"
                              x-data="{
                                  showCurrent: false,
                                  showNew: false,
                                  showConfirm: false,
                                  newPassword: '',
                                  get strength() {
                                      const p = this.newPassword;
                                      if (!p) return { score: 0, label: '', color: 'bg-slate-200', text: 'text-slate-400', width: '0%' };
                                      let score = 0;
                                      if (p.length >= 8) score++;
                                      if (/[A-Z]/.test(p)) score++;
                                      if (/[0-9]/.test(p)) score++;
                                      if (/[^A-Za-z0-9]/.test(p)) score++;
                                      if (p.length >= 12) score++;

                                      if (score <= 2) return { score: 1, label: 'Weak', color: 'bg-rose-500', text: 'text-rose-600', width: '33%' };
                                      if (score <= 4) return { score: 2, label: 'Fair', color: 'bg-amber-500', text: 'text-amber-600', width: '66%' };
                                      return { score: 3, label: 'Strong', color: 'bg-emerald-500', text: 'text-emerald-600', width: '100%' };
                                  }
                              }">
                            @csrf
                            @method('PUT')

                            <div class="space-y-4">
                                {{-- Current Password --}}
                                <div>
                                    <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Current Password <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input :type="showCurrent ? 'text' : 'password'" id="current_password" name="current_password" required
                                               class="w-full pl-4 pr-11 py-2.5 rounded-xl border @error('current_password') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 transition-all">
                                        <button type="button" @click="showCurrent = !showCurrent"
                                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                            <svg x-show="!showCurrent" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showCurrent" x-cloak width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- New Password --}}
                                <div>
                                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        New Security Password <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input :type="showNew ? 'text' : 'password'" id="password" name="password" required
                                               x-model="newPassword"
                                               class="w-full pl-4 pr-11 py-2.5 rounded-xl border @error('password') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 transition-all">
                                        <button type="button" @click="showNew = !showNew"
                                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                            <svg x-show="!showNew" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showNew" x-cloak width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                        </button>
                                    </div>

                                    {{-- Live Password Strength Meter --}}
                                    <div class="mt-2" x-show="newPassword.length > 0" x-cloak x-transition.opacity>
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="text-slate-500 font-medium">Strength:</span>
                                            <span class="font-bold" :class="strength.text" x-text="strength.label"></span>
                                        </div>
                                        <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300"
                                                 :class="strength.color"
                                                 :style="'width: ' + strength.width"></div>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1">Must be 8+ characters combining uppercase, numbers, and symbols.</p>
                                    </div>

                                    @error('password')
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Confirm Password --}}
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Confirm New Password <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required
                                               class="w-full pl-4 pr-11 py-2.5 rounded-xl border @error('password_confirmation') border-rose-300 bg-rose-50/50 @else border-slate-200 bg-white/70 @enderror text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 transition-all">
                                        <button type="button" @click="showConfirm = !showConfirm"
                                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                            <svg x-show="!showConfirm" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showConfirm" x-cloak width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Password Action --}}
                            <div class="flex items-center justify-end pt-2">
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 shadow-md shadow-sky-600/25 transition-all duration-200">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>Update Security Password</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Right Column (Sidebar Cards) --}}
                <div class="lg:col-span-4 space-y-6">
                    {{-- Account Security & Access Privileges Summary Card --}}
                    <div class="glass-card rounded-3xl p-6 border border-white/80 shadow-lg space-y-5">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-base font-bold text-slate-800 font-jakarta">Account & Privileges</h3>
                                <p class="text-xs text-slate-500">Security standing & RBAC access levels</p>
                            </div>
                        </div>

                        {{-- Metadata List --}}
                        <div class="space-y-3 text-xs">
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100/80">
                                <span class="text-slate-500 font-medium">Assigned Role</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Administrator
                                </span>
                            </div>

                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100/80">
                                <span class="text-slate-500 font-medium">Email Status</span>
                                @if($user->email_verified_at)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Verified
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Pending Verification
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100/80">
                                <span class="text-slate-500 font-medium">Account Status</span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-bold text-emerald-600 bg-emerald-50/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            </div>

                            <div class="flex items-center justify-between py-1.5">
                                <span class="text-slate-500 font-medium">Session Guard</span>
                                <span class="font-semibold text-slate-700">Web / CSRF Guarded</span>
                            </div>
                        </div>

                        {{-- RBAC Privileges Pills --}}
                        <div class="pt-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-2.5">
                                Granted Role Privileges (RBAC)
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">Doctor Management (CRUD)</span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">Nurse Management (CRUD)</span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">Pharmacist Management (CRUD)</span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">Patient Records Oversight</span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">Appointment Control</span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">Analytics & CSV Reports</span>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Navigation Links Card --}}
                    <div class="glass-card rounded-3xl p-6 border border-white/80 shadow-lg space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                            <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-base font-bold text-slate-800 font-jakarta">Clinic Management</h3>
                                <p class="text-xs text-slate-500">Quick shortcuts to platform modules</p>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <a href="{{ route('admin.doctors.index') }}"
                               class="group flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </span>
                                    Manage Doctors
                                </span>
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-slate-400 group-hover:translate-x-1 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('admin.nurses.index') }}"
                               class="group flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    </span>
                                    Manage Nurses
                                </span>
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-slate-400 group-hover:translate-x-1 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('admin.pharmacists.index') }}"
                               class="group flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                    </span>
                                    Manage Pharmacists
                                </span>
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-slate-400 group-hover:translate-x-1 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('admin.patients.index') }}"
                               class="group flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </span>
                                    Patients Directory
                                </span>
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-slate-400 group-hover:translate-x-1 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('admin.reports.index') }}"
                               class="group flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </span>
                                    Clinical & Financial Reports
                                </span>
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="text-slate-400 group-hover:translate-x-1 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ RESPONSIVE FOOTER ══════════════════════════════════════ --}}
            <footer class="pt-6 pb-8 border-t border-slate-200/60 mt-12 text-slate-500 text-xs">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-emerald-600 flex items-center justify-center shadow-xs">
                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </span>
                        <span class="font-jakarta font-bold text-slate-700">Family Care Medical Center</span>
                        <span>— Clinical Activity Management System (CAMS)</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            System Operational
                        </span>
                        <span>•</span>
                        <span>SSL 256-Bit Encrypted</span>
                    </div>
                </div>
            </footer>
        </main>
    </div>

</body>
</html>

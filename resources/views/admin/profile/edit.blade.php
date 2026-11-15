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
        </main>
    </div>

</body>
</html>

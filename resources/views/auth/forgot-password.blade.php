<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — MediCare24</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/40 to-sky-50/40 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo & Brand Header -->
        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center gap-2 mb-2 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <span class="font-display font-extrabold text-2xl tracking-tight text-slate-800">
                    MediCare<span class="text-emerald-600">24</span>
                </span>
            </a>
            <p class="text-xs font-semibold tracking-wider uppercase text-slate-500">Family Care Medical Center & Pharmacy</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 sm:p-10">
            <!-- Header Icon & Title -->
            <div class="text-center mb-6">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-3 shadow-inner">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <h1 class="font-display font-bold text-2xl text-slate-800">Forgot Password?</h1>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Enter the email address associated with your MediCare24 account. We'll send you a secure link to reset your password.
                </p>
            </div>

            @if (app()->environment('local') && config('mail.default') === 'log')
                <!-- Local Dev Info Banner -->
                <div class="mb-5 p-3 rounded-xl bg-amber-50/90 border border-amber-200/80 text-amber-800 text-xs flex items-start gap-2.5 shadow-sm">
                    <svg class="w-4 h-4 text-amber-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="leading-relaxed">
                        <span class="font-semibold">Local Dev Mode:</span> Mailer is set to <code class="px-1 py-0.5 bg-amber-100 rounded text-[11px] font-mono font-semibold">log</code>. Password reset emails are written directly to <code class="px-1 py-0.5 bg-amber-100 rounded text-[11px] font-mono font-semibold">storage/logs/laravel.log</code>.
                    </div>
                </div>
            @endif

            <!-- Session Status Banner -->
            @if (session('status'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 flex items-start gap-3 shadow-sm" role="alert">
                    <div class="text-emerald-600 mt-0.5 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="text-xs sm:text-sm font-medium leading-relaxed">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <!-- Dismissible Error Alert Banner -->
            @if ($errors->has('email'))
                <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-800 flex items-start justify-between gap-3 shadow-sm" role="alert">
                    <div class="flex items-start gap-3">
                        <div class="text-rose-600 mt-0.5 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="text-xs sm:text-sm font-medium leading-relaxed">
                            {{ $errors->first('email') }}
                        </div>
                    </div>
                    <button type="button" @click="show = false" class="text-rose-400 hover:text-rose-600 focus:outline-none flex-shrink-0" aria-label="Dismiss alert">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" x-data="{ submitting: false }" @submit="submitting = true" class="space-y-5">
                @csrf

                <!-- Email Input -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-slate-700 tracking-wide uppercase">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="e.g. doctor@familycare.lk"
                               required
                               autofocus
                               class="w-full pl-11 pr-4 py-3 bg-slate-50/70 border @error('email') border-rose-300 bg-rose-50/30 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-emerald-500/20 @enderror rounded-xl text-sm placeholder:text-slate-400 transition-all focus:outline-none focus:ring-4 shadow-sm" />
                    </div>
                    @error('email')
                        <div class="flex items-center gap-1.5 mt-1.5 text-xs text-rose-600 font-medium">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Action Button -->
                <div>
                    <button type="submit"
                            :disabled="submitting"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200 flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                        <template x-if="submitting">
                            <span class="inline-flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Sending Link...</span>
                            </span>
                        </template>
                        <template x-if="!submitting">
                            <span class="inline-flex items-center gap-2">
                                <span>Send Reset Link</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                        </template>
                    </button>
                </div>

                <!-- Back to Login -->
                <div class="pt-2 text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Back to Sign In</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

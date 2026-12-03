<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>For Healthcare Providers — MediCare24</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased" x-data="{ mobileOpen: false }">

    @include('layout.navigation')

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-emerald-50/70 via-white to-slate-50 py-16 sm:py-24 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-100/80 text-emerald-800 text-xs font-semibold tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        MediCare24 Clinical Ecosystem
                    </div>

                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 tracking-tight leading-tight">
                        Integrated Clinical Portals for <span class="bg-gradient-to-r from-emerald-600 to-sky-600 bg-clip-text text-transparent">Healthcare Providers</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        A unified digital workspace tailored for doctors, nurses, pharmacists, and clinic administrators. Streamline appointment triage, digital charting, and prescription fulfillment with role-based security.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Role-Based Access
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Real-Time EHR Sync
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            HIPAA-Grade Security
                        </div>
                    </div>
                </div>

                {{-- Hero Visual / Card --}}
                <div class="lg:col-span-5">
                    <div class="relative bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                        <div class="absolute -top-12 -right-12 w-48 h-48 bg-gradient-to-br from-emerald-100/60 to-sky-100/60 rounded-full blur-2xl -z-0"></div>

                        <div class="relative z-10 space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-display font-bold text-slate-900 text-base">Provider Gateway</h3>
                                        <p class="text-xs text-slate-400">Clinical &amp; Administrative Systems</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Authenticated</span>
                            </div>

                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 text-sm text-slate-600 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                                    <span>Staff Session Security</span>
                                    <span class="text-emerald-600 font-semibold">2FA &amp; Encrypted Tokens</span>
                                </div>
                                <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-sky-500 h-full w-[100%]"></div>
                                </div>
                                <p class="text-xs text-slate-400 pt-1">
                                    Protected by Laravel multi-role authorization policies and audit-logged operations.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Provider Roles Grid Section --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Role-Specific Workspaces</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-3">Tailored Portals for Every Clinical Role</h2>
                <p class="text-slate-500 text-sm mt-2">Sign in to your designated clinical station to manage patients, workflows, and medical records.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Card 1: Doctor Portal --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group flex flex-col justify-between">
                    <div>
                        <span class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Doctor Portal</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                            Consultation queues, HD video calls, nurse-recorded vitals review, clinical charting, and instantaneous digital prescriptions.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-100/70 px-2.5 py-0.5 rounded-full">Consultations</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 no-underline">Access &rarr;</a>
                    </div>
                </div>

                {{-- Card 2: Nurse Station & Triage --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group flex flex-col justify-between">
                    <div>
                        <span class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-5 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </span>
                        <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Nurse Station</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                            Patient intake, walk-in registration, vitals recording (BP, pulse, temp, SpO2), appointment triage approvals, and lab specimen processing.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-sky-700 bg-sky-100/70 px-2.5 py-0.5 rounded-full">Triage &amp; Vitals</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 no-underline">Access &rarr;</a>
                    </div>
                </div>

                {{-- Card 3: Pharmacy Dispensary --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group flex flex-col justify-between">
                    <div>
                        <span class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </span>
                        <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Pharmacy Dispensary</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                            Live prescription orders, medication inventory management, dosage verification, drug-interaction safety, and patient dispensing.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-100/70 px-2.5 py-0.5 rounded-full">Medication</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 no-underline">Access &rarr;</a>
                    </div>
                </div>

                {{-- Card 4: Clinic Admin --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group flex flex-col justify-between">
                    <div>
                        <span class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-5 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Clinic Administration</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                            Staff onboarding, consultation room assignments, specialty configuration, master audit logs, and diagnostic lab booking governance.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-purple-700 bg-purple-100/70 px-2.5 py-0.5 rounded-full">Governance</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-purple-600 hover:text-purple-700 no-underline">Access &rarr;</a>
                    </div>
                </div>
            </div>

            {{-- Staff Login CTA Banner --}}
            <div class="mt-16 bg-gradient-to-r from-emerald-700 to-sky-700 rounded-3xl p-8 sm:p-10 text-white shadow-xl shadow-emerald-900/10 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="space-y-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-200 bg-white/10 px-3 py-1 rounded-full">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Staff Authentication
                    </div>
                    <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white">Authorized Medical &amp; Clinical Staff Only</h3>
                    <p class="text-emerald-100 text-sm max-w-xl">
                        Log in with your official clinic credentials to launch your role workspace. All login attempts and clinical actions are logged and audited.
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 px-8 py-4 bg-white text-emerald-800 hover:bg-emerald-50 rounded-2xl font-bold text-sm sm:text-base shadow-lg shadow-black/10 hover:shadow-xl transition-all duration-200 no-underline">
                        <span>Staff Sign In</span>
                        <svg class="w-5 h-5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-400">
            <p>&copy; {{ date('Y') }} MediCare24 · Family Care Clinic Provider Services. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>

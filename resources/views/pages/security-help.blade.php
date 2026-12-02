<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Security &amp; Help Center — MediCare24</title>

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
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Help Center &amp; Patient Trust
                    </div>

                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 tracking-tight leading-tight">
                        Security Standards &amp; <span class="bg-gradient-to-r from-emerald-600 to-sky-600 bg-clip-text text-transparent">Patient Support</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        At Family Care Clinic, protecting your personal health information is our highest priority. Find help with appointments, learn about our security protocols, or contact our support team.
                    </p>

                    {{-- Contact Quick Badges --}}
                    <div class="flex flex-wrap gap-4 pt-2">
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            +94 11 234 5678
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            support@medicare24.lk
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Daily 7:00 AM – 11:00 PM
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-display font-bold text-slate-900 text-base">Security Compliance</h3>
                                        <p class="text-xs text-slate-400">Family Care Clinic IT Security</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">ISO 27001</span>
                            </div>

                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 text-sm text-slate-600 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                                    <span>Data Encryption at Rest &amp; Transit</span>
                                    <span class="text-emerald-600 font-semibold">AES-256 / TLS 1.3</span>
                                </div>
                                <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-sky-500 h-full w-[100%]"></div>
                                </div>
                                <p class="text-xs text-slate-400 pt-1">
                                    Strict role-based isolation ensures medical files are accessible only to your assigned care team.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Security Highlights --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Data Protection</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-3">Built-In Clinical Security Pillars</h2>
                <p class="text-slate-500 text-sm mt-2">Enterprise-grade security controls safeguarding patient records across every department.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-slate-50 rounded-2xl p-7 border border-slate-100 hover:border-emerald-200 transition-all">
                    <span class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">256-Bit Data Encryption</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        All patient medical records, diagnostic lab tests, and chat interactions are protected by AES-256 encryption at rest and TLS 1.3 in transit.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-2xl p-7 border border-slate-100 hover:border-emerald-200 transition-all">
                    <span class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Role Isolation &amp; Audit</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Granular role permissions ensure doctors, nurses, and pharmacists only access records relevant to immediate clinical care.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-2xl p-7 border border-slate-100 hover:border-emerald-200 transition-all">
                    <span class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Compliance &amp; Privacy</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Designed around international healthcare data privacy standards. Your personal data is never sold or shared without explicit consent.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Alpine.js FAQ Section --}}
    <section class="py-16 sm:py-20 bg-slate-50 border-t border-slate-100" x-data="{ activeAccordion: 1 }">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-sky-50 px-3 py-1 rounded-full border border-sky-100">Got Questions?</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-3">Frequently Asked Questions</h2>
                <p class="text-slate-500 text-sm mt-2">Find answers to common questions about appointments, records, and security.</p>
            </div>

            <div class="space-y-4">
                {{-- FAQ Item 1 --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all">
                    <button type="button" @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                        <span class="font-display font-bold text-slate-900 text-base sm:text-lg">How do I book an online appointment or video consult?</span>
                        <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0 ml-4" :class="{ 'rotate-180 text-emerald-600': activeAccordion === 1 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeAccordion === 1" x-transition.opacity x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Visit the <a href="{{ route('doctors.index') }}" class="text-emerald-600 font-semibold underline">Find Doctors</a> page to choose your doctor, select an available date and time slot, and confirm your booking. If you prefer online consultations, select a video-capable slot and join directly via your browser.
                    </div>
                </div>

                {{-- FAQ Item 2 --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all">
                    <button type="button" @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                        <span class="font-display font-bold text-slate-900 text-base sm:text-lg">Are my video consultations and health records private?</span>
                        <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0 ml-4" :class="{ 'rotate-180 text-emerald-600': activeAccordion === 2 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeAccordion === 2" x-transition.opacity x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Yes, absolutely. Video sessions are encrypted point-to-point. Electronic medical records, vitals recorded by clinic nurses, and prescriptions can only be seen by yourself and the healthcare professionals assigned to your care.
                    </div>
                </div>

                {{-- FAQ Item 3 --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all">
                    <button type="button" @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                        <span class="font-display font-bold text-slate-900 text-base sm:text-lg">How do I book laboratory diagnostic tests?</span>
                        <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0 ml-4" :class="{ 'rotate-180 text-emerald-600': activeAccordion === 3 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeAccordion === 3" x-transition.opacity x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Navigate to the <a href="{{ route('lab-tests.index') }}" class="text-emerald-600 font-semibold underline">Lab Tests</a> catalog, choose from routine blood panels, metabolic screenings, or cardiac checks, and schedule your preferred test date. You will receive a unique booking reference (e.g., LAB-XXXXXXXX).
                    </div>
                </div>

                {{-- FAQ Item 4 --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all">
                    <button type="button" @click="activeAccordion = activeAccordion === 4 ? null : 4" class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                        <span class="font-display font-bold text-slate-900 text-base sm:text-lg">What should I do if I cannot sign in or need a password reset?</span>
                        <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0 ml-4" :class="{ 'rotate-180 text-emerald-600': activeAccordion === 4 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeAccordion === 4" x-transition.opacity x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Click on "Forgot Password" on the login screen or navigate to <a href="{{ route('password.request') }}" class="text-emerald-600 font-semibold underline">Password Reset</a>. Enter your registered email address to receive an immediate password reset link with a 60-minute expiration.
                    </div>
                </div>
            </div>

            {{-- Help Desk Direct Callout --}}
            <div id="contact" class="mt-12 scroll-mt-24 bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm text-center space-y-4">
                <h3 class="font-display font-bold text-slate-900 text-xl">Still need assistance?</h3>
                <p class="text-slate-600 text-sm max-w-xl mx-auto">
                    Our Family Care Clinic patient support desk is available daily from 7:00 AM to 11:00 PM to help you with booking, referrals, or inquiries.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    <a href="tel:+94112345678" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition-all no-underline shadow-md shadow-emerald-600/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Call +94 11 234 5678
                    </a>
                    <a href="mailto:support@medicare24.lk" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm hover:bg-slate-200 transition-all no-underline">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Email Support
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-400">
            <p>&copy; {{ date('Y') }} MediCare24 · Family Care Clinic Security &amp; Help Desk. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>

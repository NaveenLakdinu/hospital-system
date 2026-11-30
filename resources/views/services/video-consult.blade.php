<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Video Consultation — MediCare24</title>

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
                        Telehealth &amp; Online Consultations
                    </div>

                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 tracking-tight leading-tight">
                        Consult Certified Doctors Online with <span class="bg-gradient-to-r from-emerald-600 to-sky-600 bg-clip-text text-transparent">MediCare24</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Connect face-to-face with board-certified general physicians and specialists from the comfort of your home. Experience zero waiting rooms, digital prescriptions, and private HD video calls tailored for your family.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            End-to-End Encrypted
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Instant &amp; Scheduled Slots
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Verified Medical Records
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-display font-bold text-slate-900 text-base">Telehealth Room</h3>
                                        <p class="text-xs text-slate-400">Family Care Clinic Virtual Wing</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Live 24/7</span>
                            </div>

                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 text-sm text-slate-600 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                                    <span>Session Quality</span>
                                    <span class="text-emerald-600 font-semibold">1080p HD Ultra-Low Latency</span>
                                </div>
                                <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-sky-500 h-full w-[95%]"></div>
                                </div>
                                <p class="text-xs text-slate-400 pt-1">
                                    Integrated with patient electronic health records (EHR) and electronic prescriptions.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Workflow Steps Section --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Simple 3-Step Process</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-3">How Video Consultation Works</h2>
                <p class="text-slate-500 text-sm mt-2">Get medical attention from anywhere in three easy steps.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Step 1 --}}
                <div class="relative bg-slate-50 rounded-2xl p-7 border border-slate-100 hover:border-emerald-200 transition-all">
                    <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-bold flex items-center justify-center text-sm shadow-md shadow-emerald-600/30 mb-5">1</span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Choose Doctor &amp; Slot</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Select a certified physician across cardiology, pediatrics, general medicine, and more. Choose immediate availability or schedule in advance.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="relative bg-slate-50 rounded-2xl p-7 border border-slate-100 hover:border-emerald-200 transition-all">
                    <span class="w-10 h-10 rounded-xl bg-sky-500 text-white font-bold flex items-center justify-center text-sm shadow-md shadow-sky-500/30 mb-5">2</span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Join HD Video Room</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Tap into your secure, encrypted consultation room directly from your browser. Discuss symptoms, share photos, and ask questions freely.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="relative bg-slate-50 rounded-2xl p-7 border border-slate-100 hover:border-emerald-200 transition-all">
                    <span class="w-10 h-10 rounded-xl bg-emerald-700 text-white font-bold flex items-center justify-center text-sm shadow-md shadow-emerald-700/30 mb-5">3</span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Digital Rx &amp; Follow-up</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Receive a verified digital prescription saved to your patient portal. Send orders directly to our partner pharmacy or download a PDF.
                    </p>
                </div>
            </div>

            {{-- Hours & Booking CTA Banner --}}
            <div class="mt-16 bg-gradient-to-r from-emerald-700 to-sky-700 rounded-3xl p-8 sm:p-10 text-white shadow-xl shadow-emerald-900/10 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="space-y-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-200 bg-white/10 px-3 py-1 rounded-full">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Consultation Hours
                    </div>
                    <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white">Daily 7:00 AM – 11:00 PM</h3>
                    <p class="text-emerald-100 text-sm max-w-xl">
                        Doctors are on standby now. Book your virtual appointment or start an instant tele-triage consultation.
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="{{ route('doctors.index') }}" class="inline-flex items-center gap-2.5 px-8 py-4 bg-white text-emerald-800 hover:bg-emerald-50 rounded-2xl font-bold text-sm sm:text-base shadow-lg shadow-black/10 hover:shadow-xl transition-all duration-200 no-underline">
                        <span>Find &amp; Book a Doctor</span>
                        <svg class="w-5 h-5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-400">
            <p>&copy; {{ date('Y') }} MediCare24 · Family Care Clinic Telehealth Services. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>

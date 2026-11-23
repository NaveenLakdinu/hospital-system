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

    {{-- Footer --}}
    <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-400">
            <p>&copy; {{ date('Y') }} MediCare24 · Family Care Clinic Security &amp; Help Desk. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>

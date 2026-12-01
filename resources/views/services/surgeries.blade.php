<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Surgeries — MediCare24</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body
    class="bg-white text-slate-900 antialiased"
    x-data="{ showAuthModal: false }"
>

    {{-- Shared Navbar --}}
    @include('layout.navigation')


    {{-- ========================================================= --}}
    {{-- HERO                                                      --}}
    {{-- ========================================================= --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-emerald-50/80 via-white to-white">
        <div class="absolute -top-32 -right-24 h-80 w-80 rounded-full bg-sky-100/60 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-emerald-100/60 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-16 sm:py-20 lg:py-24">
            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-white px-4 py-2 text-xs font-semibold text-slate-600 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Specialist surgical care with MediCare24
                    </div>

                    <h1 class="font-display mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.08] tracking-tight text-slate-900">
                        Expert care for every
                        <span class="block bg-gradient-to-r from-emerald-600 to-sky-500 bg-clip-text text-transparent">
                            surgical journey
                        </span>
                    </h1>

                    <p class="mt-6 max-w-xl text-base sm:text-lg leading-relaxed text-slate-600">
                        Explore surgical specialties, connect with experienced doctors,
                        and take the next step in your care with confidence.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3">
                        <a
                            href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                            @guest
                                @click.prevent="showAuthModal = true"
                            @endguest
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700"
                        >
                            Find a Surgeon
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>

                        <a
                            href="#specialties"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 transition hover:border-emerald-300 hover:text-emerald-700"
                        >
                            Explore Specialties
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-500">
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">✓</span>
                            Verified doctors
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-sky-100 text-sky-600">✓</span>
                            Easy appointments
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-violet-100 text-violet-600">✓</span>
                            Patient-focused care
                        </span>
                    </div>
                </div>

                <div class="relative hidden lg:flex min-h-[460px] items-center justify-center">
                    <div class="absolute h-80 w-80 rounded-full bg-gradient-to-br from-emerald-100 to-sky-100"></div>

                    <div class="relative z-10 flex h-64 w-64 items-center justify-center rounded-[2.5rem] bg-gradient-to-br from-emerald-600 to-sky-500 shadow-2xl shadow-emerald-600/20">
                        <svg class="h-28 w-28 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="12" cy="7" r="4" stroke-width="1.4"/>
                            <path stroke-linecap="round" stroke-width="1.4" d="M5 21c0-4.2 3-7 7-7s7 2.8 7 7"/>
                            <path stroke-linecap="round" stroke-width="1.4" d="M8 15v2m8-2v2"/>
                        </svg>
                    </div>

                    <div class="absolute top-10 left-3 z-20 w-52 rounded-2xl border border-slate-100 bg-white p-4 shadow-xl">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                ✓
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-slate-900">Trusted Care</p>
                                <p class="mt-0.5 text-xs text-slate-400">Qualified specialists</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-10 right-0 z-20 w-56 rounded-2xl border border-slate-100 bg-white p-4 shadow-xl">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-slate-900">Easy Booking</p>
                                <p class="mt-0.5 text-xs text-slate-400">Find & book doctors</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ========================================================= --}}
    {{-- SPECIALTIES                                               --}}
    {{-- ========================================================= --}}
    <section id="specialties" class="bg-slate-50/80 py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-600">
                        Surgical Specialties
                    </span>
                    <h2 class="font-display mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        Find care for your surgical needs
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm sm:text-base text-slate-500">
                        Explore common surgical specialties and connect with a suitable doctor.
                    </p>
                </div>

                <a
                    href="{{ route('doctors.index') }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-full border-2 border-emerald-600 px-5 py-2.5 text-sm font-bold text-emerald-600 transition hover:bg-emerald-600 hover:text-white"
                >
                    View All Doctors
                </a>
            </div>

            @php
                $specialties = [
                    [
                        'title' => 'General Surgery',
                        'text' => 'Surgical care for abdominal, digestive and other common conditions.',
                        'iconBg' => 'bg-emerald-50',
                        'iconText' => 'text-emerald-600',
                        'border' => 'hover:border-emerald-200',
                        'label' => 'text-emerald-600',
                        'icon' => 'plus',
                    ],
                    [
                        'title' => 'Orthopaedic Surgery',
                        'text' => 'Care for bones, joints, fractures, injuries and musculoskeletal conditions.',
                        'iconBg' => 'bg-sky-50',
                        'iconText' => 'text-sky-500',
                        'border' => 'hover:border-sky-200',
                        'label' => 'text-sky-500',
                        'icon' => 'bone',
                    ],
                    [
                        'title' => 'Cardiac Surgery',
                        'text' => 'Specialist surgical care for heart and cardiovascular conditions.',
                        'iconBg' => 'bg-rose-50',
                        'iconText' => 'text-rose-500',
                        'border' => 'hover:border-rose-200',
                        'label' => 'text-rose-500',
                        'icon' => 'heart',
                    ],
                    [
                        'title' => 'ENT Surgery',
                        'text' => 'Treatment for ear, nose, throat, sinus and related conditions.',
                        'iconBg' => 'bg-violet-50',
                        'iconText' => 'text-violet-600',
                        'border' => 'hover:border-violet-200',
                        'label' => 'text-violet-600',
                        'icon' => 'ear',
                    ],
                    [
                        'title' => 'Gynaecological Surgery',
                        'text' => "Specialist surgical care for women's reproductive health conditions.",
                        'iconBg' => 'bg-pink-50',
                        'iconText' => 'text-pink-600',
                        'border' => 'hover:border-pink-200',
                        'label' => 'text-pink-600',
                        'icon' => 'female',
                    ],
                    [
                        'title' => 'Urological Surgery',
                        'text' => 'Surgical assessment and treatment related to urinary system conditions.',
                        'iconBg' => 'bg-amber-50',
                        'iconText' => 'text-amber-600',
                        'border' => 'hover:border-amber-200',
                        'label' => 'text-amber-600',
                        'icon' => 'urology',
                    ],
                ];
            @endphp

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($specialties as $specialty)
                    <a
                        href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                        @guest
                            @click.prevent="showAuthModal = true"
                        @endguest
                        class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl {{ $specialty['border'] }}"
                    >
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $specialty['iconBg'] }} {{ $specialty['iconText'] }} transition group-hover:scale-105">
                            @if ($specialty['icon'] === 'plus')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-width="1.7" d="M12 4v16M4 12h16"/>
                                </svg>
                            @elseif ($specialty['icon'] === 'bone')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-width="1.7" d="M7 5l10 14"/>
                                    <circle cx="6" cy="4" r="2" stroke-width="1.7"/>
                                    <circle cx="18" cy="20" r="2" stroke-width="1.7"/>
                                </svg>
                            @elseif ($specialty['icon'] === 'heart')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 00-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 000-7.8z"/>
                                </svg>
                            @elseif ($specialty['icon'] === 'ear')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-width="1.7" d="M12 3a7 7 0 017 7c0 4.5-4 5-4 9"/>
                                    <path stroke-linecap="round" stroke-width="1.7" d="M15 21a3 3 0 01-3-3"/>
                                </svg>
                            @elseif ($specialty['icon'] === 'female')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <circle cx="12" cy="8" r="4" stroke-width="1.7"/>
                                    <path stroke-linecap="round" stroke-width="1.7" d="M12 12v9M8 18h8"/>
                                </svg>
                            @else
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-width="1.7" d="M7 3c-3 2-4 6-2 9 1 2 3 3 5 2M17 3c3 2 4 6 2 9-1 2-3 3-5 2"/>
                                    <path stroke-linecap="round" stroke-width="1.7" d="M10 14v7M14 14v7"/>
                                </svg>
                            @endif
                        </div>

                        <h3 class="font-display mt-5 text-lg font-bold text-slate-900">
                            {{ $specialty['title'] }}
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            {{ $specialty['text'] }}
                        </p>

                        <span class="mt-5 inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wide {{ $specialty['label'] }}">
                            Find specialist →
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ========================================================= --}}
    {{-- CARE JOURNEY                                              --}}
    {{-- ========================================================= --}}
    <section class="py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="mx-auto max-w-2xl text-center">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-500">
                    Simple Care Journey
                </span>
                <h2 class="font-display mt-2 text-3xl font-extrabold text-slate-900">
                    From consultation to treatment
                </h2>
                <p class="mt-3 text-slate-500">
                    MediCare24 helps you move through each step clearly and confidently.
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $steps = [
                        ['n' => '01', 'title' => 'Choose Specialty', 'text' => 'Select the surgical area most closely related to your condition.', 'bg' => 'bg-emerald-600'],
                        ['n' => '02', 'title' => 'Find a Doctor', 'text' => 'Browse available specialists and choose a suitable doctor.', 'bg' => 'bg-sky-500'],
                        ['n' => '03', 'title' => 'Consultation', 'text' => 'Discuss symptoms, diagnosis and treatment options with the doctor.', 'bg' => 'bg-violet-500'],
                        ['n' => '04', 'title' => 'Treatment Plan', 'text' => 'Your medical team determines the most appropriate next steps.', 'bg' => 'bg-amber-500'],
                    ];
                @endphp

                @foreach ($steps as $step)
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $step['bg'] }} text-sm font-extrabold text-white">
                            {{ $step['n'] }}
                        </span>
                        <h3 class="font-display mt-5 font-bold text-slate-900">
                            {{ $step['title'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            {{ $step['text'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ========================================================= --}}
    {{-- WHY MEDICARE24                                            --}}
    {{-- ========================================================= --}}
    <section class="bg-gradient-to-r from-emerald-600 to-sky-500 py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center">

                <div>
                    <span class="inline-flex rounded-full bg-white/15 px-4 py-1.5 text-xs font-semibold text-white">
                        Why MediCare24?
                    </span>

                    <h2 class="font-display mt-4 text-3xl sm:text-4xl font-extrabold leading-tight text-white">
                        Find specialist care with confidence
                    </h2>

                    <p class="mt-4 max-w-xl leading-relaxed text-white/80">
                        Discover doctors, book appointments and manage your healthcare journey in one secure place.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @php
                        $benefits = [
                            ['value' => '✓', 'title' => 'Verified Doctors', 'text' => 'Connect with registered medical professionals.'],
                            ['value' => '24/7', 'title' => 'Digital Access', 'text' => 'Access healthcare services online when you need them.'],
                            ['value' => 'Fast', 'title' => 'Easy Booking', 'text' => 'Search and schedule appointments quickly.'],
                            ['value' => 'Secure', 'title' => 'Protected Care', 'text' => 'Healthcare information is handled with privacy in mind.'],
                        ];
                    @endphp

                    @foreach ($benefits as $benefit)
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 text-white backdrop-blur">
                            <div class="font-display text-2xl font-extrabold">
                                {{ $benefit['value'] }}
                            </div>
                            <div class="mt-2 font-bold">
                                {{ $benefit['title'] }}
                            </div>
                            <p class="mt-1 text-sm leading-relaxed text-white/70">
                                {{ $benefit['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    {{-- ========================================================= --}}
    {{-- MEDICAL NOTICE                                            --}}
    {{-- ========================================================= --}}
    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-6 sm:flex-row">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3.75m0 3.75h.008M12 3l9 16.5H3L12 3z"/>
                    </svg>
                </span>

                <div>
                    <h3 class="font-display font-bold text-slate-900">
                        Medical Information Notice
                    </h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                        Surgical treatment should only be considered after evaluation by an appropriately qualified healthcare professional.
                        This page is intended to help users discover specialties and connect with suitable doctors.
                    </p>
                </div>
            </div>
        </div>
    </section>


    {{-- ========================================================= --}}
    {{-- FOOTER                                                    --}}
    {{-- ========================================================= --}}
    <footer class="bg-slate-900 py-10 text-slate-400">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="font-display text-lg font-bold text-white">
                        Medi<span class="text-sky-400">Care</span>24
                    </div>
                    <p class="mt-1 text-sm">
                        Better access to trusted healthcare.
                    </p>
                </div>

                <div class="flex flex-wrap gap-5 text-sm">
                    <a href="{{ route('doctors.index') }}" class="transition hover:text-white">Find Doctors</a>
                    <a href="{{ route('services.surgeries') }}" class="text-white">Surgeries</a>
                    <a href="{{ Route::has('lab.index') ? route('lab.index') : '#' }}" class="transition hover:text-white">Lab Tests</a>
                    <a href="{{ Route::has('chatbot.index') ? route('chatbot.index') : '#' }}" class="transition hover:text-white">AI Chat Bot</a>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-800 pt-6 text-xs">
                © {{ date('Y') }} MediCare24. All rights reserved.
            </div>
        </div>
    </footer>


    {{-- ========================================================= --}}
    {{-- AUTH MODAL                                                --}}
    {{-- ========================================================= --}}
    <div
        x-show="showAuthModal"
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center px-4"
        @keydown.escape.window="showAuthModal = false"
    >
        <div
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"
            @click="showAuthModal = false"
        ></div>

        <div
            x-show="showAuthModal"
            x-transition
            class="relative w-full max-w-sm rounded-2xl bg-white p-8 text-center shadow-2xl"
        >
            <button
                type="button"
                @click="showAuthModal = false"
                class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
            >
                ✕
            </button>

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-50 to-sky-50 text-emerald-600">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>

            <h2 class="font-display mt-5 text-xl font-extrabold text-slate-900">
                Sign in to continue
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Sign in or create an account to find specialists and book appointments.
            </p>

            <div class="mt-7 flex flex-col gap-3">
                <a
                    href="{{ route('login') }}"
                    class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-bold text-white transition hover:bg-emerald-700"
                >
                    Sign In
                </a>

                <a
                    href="{{ route('register') }}"
                    class="w-full rounded-xl border border-slate-200 py-3 text-sm font-bold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50"
                >
                    Create Account
                </a>
            </div>
        </div>
    </div>

</body>
</html>

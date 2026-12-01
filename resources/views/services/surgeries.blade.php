<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Surgeries &amp; Outpatient Procedures — MediCare24</title>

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
                        Daycare Surgery &amp; Outpatient Wing
                    </div>

                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 tracking-tight leading-tight">
                        Safe Minor Procedures &amp; <span class="bg-gradient-to-r from-emerald-600 to-sky-600 bg-clip-text text-transparent">Surgical Referrals</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        MediCare24 provides precision clinical outpatient care, sterile minor surgical interventions, and expedited surgeon consultations at Family Care Clinic.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Sterile Outpatient Theater
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Same-Day Discharge
                        </div>
                        <div class="flex items-center gap-2.5 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-sm text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Consultant Surgeons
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-display font-bold text-slate-900 text-base">Minor OT Unit</h3>
                                        <p class="text-xs text-slate-400">Certified Surgical Staff &amp; Equipment</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Accredited</span>
                            </div>

                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 text-sm text-slate-600 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                                    <span>Infection Control Index</span>
                                    <span class="text-emerald-600 font-semibold">99.9% Clean Standard</span>
                                </div>
                                <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-sky-500 h-full w-[99%]"></div>
                                </div>
                                <p class="text-xs text-slate-400 pt-1">
                                    Dedicated sterilisation autoclaves, HEPA-filtered clean air, and monitored recovery suites.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Procedures Grid Section --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Outpatient Capabilities</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-3">Clinical Procedures &amp; Care Services</h2>
                <p class="text-slate-500 text-sm mt-2">Comprehensive outpatient surgical interventions delivered by qualified clinicians in a sterile clinic setting.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Card 1: Minor Procedures --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group">
                    <span class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242L10.757 5.757a3 3 0 114.243 4.243L12 12z"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Minor Procedures</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                        Cyst excision, skin tag and wart removal, ingrown toenail wedge resections, and superficial biopsies performed under sterile local anesthesia.
                    </p>
                    <span class="inline-block text-[11px] font-semibold text-emerald-700 bg-emerald-100/70 px-2.5 py-0.5 rounded-full">Local Anesthesia</span>
                </div>

                {{-- Card 2: Wound Care & Suturing --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group">
                    <span class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-5 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Wound Care</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                        Laceration stitching, advanced antiseptic dressings, diabetic foot ulcer care, burn treatment, and sterile suture or staple removal.
                    </p>
                    <span class="inline-block text-[11px] font-semibold text-sky-700 bg-sky-100/70 px-2.5 py-0.5 rounded-full">Antiseptic Protocol</span>
                </div>

                {{-- Card 3: Pre & Post-Op Recovery --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group">
                    <span class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Pre &amp; Post-Op</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                        Pre-surgical clinical fitness screening, baseline blood panels, post-operative drain checks, and nurse-administered recovery monitoring.
                    </p>
                    <span class="inline-block text-[11px] font-semibold text-amber-700 bg-amber-100/70 px-2.5 py-0.5 rounded-full">Nurse Monitored</span>
                </div>

                {{-- Card 4: Specialist Referrals --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:border-emerald-200 hover:shadow-lg transition-all group">
                    <span class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-5 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <h3 class="font-display font-bold text-slate-900 text-lg mb-2">Specialist Referrals</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                        Seamless expedited referrals to affiliated general surgeons, orthopedists, and ENT specialists with full medical dossier transfers.
                    </p>
                    <span class="inline-block text-[11px] font-semibold text-purple-700 bg-purple-100/70 px-2.5 py-0.5 rounded-full">Partner Hospitals</span>
                </div>
            </div>

            {{-- Booking Assessment CTA Banner --}}
            <div class="mt-16 bg-gradient-to-r from-emerald-700 to-sky-700 rounded-3xl p-8 sm:p-10 text-white shadow-xl shadow-emerald-900/10 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="space-y-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-200 bg-white/10 px-3 py-1 rounded-full">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Clinical Consultation First
                    </div>
                    <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white">Need a Surgical Opinion or Minor Procedure?</h3>
                    <p class="text-emerald-100 text-sm max-w-xl">
                        Schedule an in-person assessment with our doctors. We evaluate your condition, discuss procedure options, and set up your minor OT slot.
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="{{ route('doctors.index') }}" class="inline-flex items-center gap-2.5 px-8 py-4 bg-white text-emerald-800 hover:bg-emerald-50 rounded-2xl font-bold text-sm sm:text-base shadow-lg shadow-black/10 hover:shadow-xl transition-all duration-200 no-underline">
                        <span>Book Assessment</span>
                        <svg class="w-5 h-5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-whit<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Surgeries — MediCare24
    </title>

    {{-- Laravel Breeze + Vite + Tailwind --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- Fonts --}}
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet"
    >


    <style>

        body {
            font-family: 'Inter', sans-serif;
        }

        .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        [x-cloak] {
            display: none !important;
        }

    </style>

</head>


<body
    class="bg-white text-slate-900 antialiased"
    x-data="{
        mobileOpen: false,
        showAuthModal: false
    }"
>


{{-- ============================================================ --}}
{{-- 1. STICKY NAVIGATION                                        --}}
{{-- ============================================================ --}}

<header
    class="
        sticky
        top-0
        z-50
        bg-white/90
        backdrop-blur-md
        border-b
        border-slate-100
    "
>

    <nav
        class="
            max-w-7xl
            mx-auto
            px-6
            py-4
            flex
            items-center
            justify-between
            gap-8
        "
    >


        {{-- Logo --}}

        <a
            href="{{ route('home') }}"
            class="flex items-center gap-2.5 shrink-0"
        >

            <span
                class="
                    w-9
                    h-9
                    rounded-xl
                    bg-gradient-to-br
                    from-emerald-600
                    to-sky-400
                    flex
                    items-center
                    justify-center
                "
            >

                <svg
                    class="w-5 h-5 text-white"
                    viewBox="0 0 24 24"
                    fill="none"
                >

                    <path
                        d="
                            M12 2
                            C9 2 6.5 4.5 6.5 7.5
                            C6.5 11 9 13 12 16
                            C15 13 17.5 11 17.5 7.5
                            C17.5 4.5 15 2 12 2Z
                        "
                        fill="currentColor"
                    />

                    <path
                        d="
                            M4 15
                            C4 19 7.5 22 12 22
                            C16.5 22 20 19 20 15
                        "
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                    />

                </svg>

            </span>


            <span
                class="
                    font-display
                    font-bold
                    text-lg
                    tracking-tight
                "
            >

                Medi<span class="text-sky-400">Care</span>24

            </span>

        </a>



        {{-- Desktop Links --}}

        <ul
            class="
                hidden
                md:flex
                items-center
                gap-8
                flex-1
            "
        >


            <li>

                <a
                    href="{{ route('doctors.index') }}"
                    class="
                        text-sm
                        font-medium
                        text-slate-700
                        hover:text-emerald-600
                        transition-colors
                    "
                >

                    Find Doctors

                </a>

            </li>



            <li>

                <a
                    href="#"
                    class="
                        text-sm
                        font-medium
                        text-slate-700
                        hover:text-emerald-600
                        transition-colors
                    "
                >

                    Video Consult

                </a>

            </li>



            <li>

                <a
                    href="#"
                    class="
                        text-sm
                        font-medium
                        text-slate-700
                        hover:text-emerald-600
                        transition-colors
                    "
                >

                    Lab Tests

                </a>

            </li>



            {{-- Active Page --}}

            <li>

                <a
                    href="{{ route('services.surgeries') }}"
                    class="
                        text-sm
                        font-bold
                        text-emerald-600
                    "
                >

                    Surgeries

                </a>

            </li>



            <li>

                <a
                    href="#"
                    class="
                        inline-flex
                        items-center
                        gap-1.5
                        text-sm
                        font-medium
                        text-slate-700
                        hover:text-emerald-600
                        transition-colors
                    "
                >

                    AI Chat Bot


                    <span
                        class="
                            relative
                            inline-flex
                            items-center
                        "
                    >

                        <span
                            class="
                                absolute
                                inline-flex
                                h-full
                                w-full
                                rounded-full
                                bg-sky-300
                                opacity-60
                                animate-ping
                            "
                        ></span>


                        <span
                            class="
                                relative
                                rounded-full
                                bg-gradient-to-r
                                from-emerald-600
                                to-sky-400
                                text-white
                                text-[10px]
                                font-bold
                                px-1.5
                                py-0.5
                                tracking-wide
                            "
                        >
                            NEW
                        </span>

                    </span>

                </a>

            </li>

        </ul>



        {{-- Right Desktop Utilities --}}

        <div
            class="
                hidden
                md:flex
                items-center
                gap-6
                shrink-0
            "
        >


            <a
                href="#"
                class="
                    hidden
                    lg:inline
                    text-xs
                    font-medium
                    text-slate-400
                    hover:text-slate-600
                    transition-colors
                "
            >
                For Providers
            </a>


            <a
                href="#"
                class="
                    hidden
                    lg:inline
                    text-xs
                    font-medium
                    text-slate-400
                    hover:text-slate-600
                    transition-colors
                "
            >
                Security & Help
            </a>



            {{-- Guest --}}

            @guest

                <div class="flex items-center gap-2">

                    <a
                        href="{{ route('login') }}"
                        class="
                            text-sm
                            font-semibold
                            text-slate-600
                            hover:text-emerald-600
                            px-4
                            py-2
                            rounded-full
                            hover:bg-emerald-50
                            transition-all
                        "
                    >
                        Sign In
                    </a>


                    <a
                        href="{{ route('register') }}"
                        class="
                            bg-emerald-600
                            hover:bg-emerald-700
                            text-white
                            px-5
                            py-2
                            rounded-full
                            font-medium
                            shadow-sm
                            hover:shadow-md
                            hover:shadow-emerald-500/20
                            text-sm
                            transition-all
                        "
                    >
                        Sign Up
                    </a>

                </div>

            @endguest



            {{-- Logged In --}}

            @auth

                <div
                    class="
                        flex
                        items-center
                        gap-4
                        bg-slate-50
                        border
                        border-slate-200/80
                        px-3.5
                        py-1.5
                        rounded-full
                    "
                >

                    <div class="flex items-center gap-2">

                        <span
                            class="
                                w-7
                                h-7
                                rounded-full
                                bg-gradient-to-br
                                from-emerald-600
                                to-sky-400
                                text-white
                                font-bold
                                flex
                                items-center
                                justify-center
                                text-xs
                                shadow-sm
                            "
                        >

                            {{
                                strtoupper(
                                    substr(
                                        Auth::user()->name,
                                        0,
                                        1
                                    )
                                )
                            }}

                        </span>


                        <span
                            class="
                                text-sm
                                font-semibold
                                text-slate-800
                            "
                        >

                            {{ Auth::user()->name }}

                        </span>

                    </div>


                    <div
                        class="w-px h-4 bg-slate-200"
                    ></div>


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="inline"
                    >

                        @csrf


                        <button
                            type="submit"
                            class="
                                text-xs
                                font-semibold
                                text-slate-500
                                hover:text-red-600
                                transition-colors
                            "
                        >
                            Log Out
                        </button>

                    </form>


                </div>

            @endauth

        </div>



        {{-- Mobile Menu Button --}}

        <button
            @click="mobileOpen = !mobileOpen"
            class="
                md:hidden
                p-2
                -mr-2
                text-slate-700
            "
            aria-label="Toggle menu"
        >

            <svg
                x-show="!mobileOpen"
                class="w-6 h-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"
                />

            </svg>


            <svg
                x-show="mobileOpen"
                x-cloak
                class="w-6 h-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                />

            </svg>

        </button>


    </nav>



    {{-- Mobile Menu --}}

    <div
        x-show="mobileOpen"
        x-cloak
        x-transition
        class="
            md:hidden
            border-t
            border-slate-100
            bg-white
            px-6
            py-5
            space-y-4
        "
    >

        <a
            href="{{ route('doctors.index') }}"
            class="
                block
                text-sm
                font-medium
                text-slate-700
            "
        >
            Find Doctors
        </a>


        <a
            href="#"
            class="
                block
                text-sm
                font-medium
                text-slate-700
            "
        >
            Video Consult
        </a>


        <a
            href="#"
            class="
                block
                text-sm
                font-medium
                text-slate-700
            "
        >
            Lab Tests
        </a>


        <a
            href="{{ route('services.surgeries') }}"
            class="
                block
                text-sm
                font-bold
                text-emerald-600
            "
        >
            Surgeries
        </a>


        <a
            href="#"
            class="
                block
                text-sm
                font-medium
                text-slate-700
            "
        >
            AI Chat Bot
        </a>


        <div
            class="
                pt-3
                border-t
                border-slate-100
                flex
                items-center
                justify-between
            "
        >

            <a
                href="#"
                class="
                    text-xs
                    font-medium
                    text-slate-400
                "
            >
                For Providers
            </a>


            <a
                href="#"
                class="
                    text-xs
                    font-medium
                    text-slate-400
                "
            >
                Security & Help
            </a>

        </div>



        {{-- Mobile Guest --}}

        @guest

            <div class="flex gap-3 pt-1">

                <a
                    href="{{ route('login') }}"
                    class="
                        flex-1
                        text-center
                        border
                        border-slate-200
                        text-slate-700
                        hover:border-emerald-400
                        hover:text-emerald-600
                        text-sm
                        font-semibold
                        px-4
                        py-2.5
                        rounded-full
                        transition-all
                    "
                >
                    Sign In
                </a>


                <a
                    href="{{ route('register') }}"
                    class="
                        flex-1
                        text-center
                        bg-emerald-600
                        hover:bg-emerald-700
                        text-white
                        text-sm
                        font-semibold
                        px-4
                        py-2.5
                        rounded-full
                        transition-all
                    "
                >
                    Sign Up
                </a>

            </div>

        @endguest



        {{-- Mobile Auth --}}

        @auth

            <div
                class="
                    pt-2
                    border-t
                    border-slate-100
                    flex
                    items-center
                    justify-between
                "
            >

                <div class="flex items-center gap-2.5">

                    <span
                        class="
                            w-8
                            h-8
                            rounded-full
                            bg-gradient-to-br
                            from-emerald-600
                            to-sky-400
                            text-white
                            font-bold
                            flex
                            items-center
                            justify-center
                            text-xs
                        "
                    >

                        {{
                            strtoupper(
                                substr(
                                    Auth::user()->name,
                                    0,
                                    1
                                )
                            )
                        }}

                    </span>


                    <span
                        class="
                            text-sm
                            font-bold
                            text-slate-800
                        "
                    >

                        {{ Auth::user()->name }}

                    </span>

                </div>


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf


                    <button
                        type="submit"
                        class="
                            text-xs
                            font-semibold
                            text-red-500
                            hover:text-red-700
                            py-1
                            px-3
                            rounded-lg
                            bg-red-50
                        "
                    >
                        Log Out
                    </button>

                </form>

            </div>

        @endauth

    </div>

</header>



{{-- ============================================================ --}}
{{-- 2. SURGERY HERO                                              --}}
{{-- ============================================================ --}}

<section
    class="
        relative
        overflow-hidden
        bg-gradient-to-b
        from-emerald-50/70
        via-white
        to-white
        pt-16
        pb-16
        px-6
    "
>


    {{-- Decorative Background --}}

    <div
        class="
            absolute
            top-10
            right-0
            w-72
            h-72
            bg-sky-100/40
            rounded-full
            blur-3xl
            pointer-events-none
        "
    ></div>


    <div
        class="
            absolute
            left-0
            bottom-0
            w-72
            h-72
            bg-emerald-100/40
            rounded-full
            blur-3xl
            pointer-events-none
        "
    ></div>



    <div
        class="
            relative
            max-w-6xl
            mx-auto
            grid
            lg:grid-cols-2
            gap-12
            items-center
        "
    >


        {{-- Hero Text --}}

        <div>


            <span
                class="
                    inline-flex
                    items-center
                    gap-2
                    bg-white
                    border
                    border-slate-200
                    shadow-sm
                    rounded-full
                    px-4
                    py-1.5
                    text-xs
                    font-semibold
                    text-slate-500
                "
            >

                <span
                    class="
                        w-1.5
                        h-1.5
                        rounded-full
                        bg-sky-400
                    "
                ></span>

                Specialist surgical care with MediCare24

            </span>



            <h1
                class="
                    font-display
                    mt-6
                    text-4xl
                    md:text-5xl
                    lg:text-6xl
                    font-extrabold
                    tracking-tight
                    text-slate-900
                    leading-[1.1]
                "
            >

                Expert care for every

                <span class="text-emerald-600">
                    surgical journey
                </span>

            </h1>



            <p
                class="
                    mt-5
                    text-slate-500
                    text-base
                    sm:text-lg
                    leading-relaxed
                    max-w-xl
                "
            >

                Explore surgical specialties, connect with
                experienced doctors, and understand the next
                steps in your care with MediCare24.

            </p>



            <div
                class="
                    mt-8
                    flex
                    flex-col
                    sm:flex-row
                    gap-3
                "
            >


                <a
                    href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                    @guest
                        @click.prevent="showAuthModal = true"
                    @endguest
                    class="
                        inline-flex
                        items-center
                        justify-center
                        gap-2
                        bg-emerald-600
                        hover:bg-emerald-700
                        text-white
                        font-semibold
                        px-6
                        py-3
                        rounded-xl
                        shadow-md
                        shadow-emerald-600/20
                        transition-all
                    "
                >

                    Find a Surgeon


                    <svg
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"
                        />

                    </svg>

                </a>



                <a
                    href="#specialties"
                    class="
                        inline-flex
                        items-center
                        justify-center
                        border
                        border-slate-200
                        bg-white
                        hover:border-emerald-300
                        hover:text-emerald-600
                        text-slate-700
                        font-semibold
                        px-6
                        py-3
                        rounded-xl
                        transition-all
                    "
                >

                    Explore Specialties

                </a>


            </div>



            {{-- Quick Trust Items --}}

            <div
                class="
                    mt-8
                    flex
                    flex-wrap
                    gap-x-6
                    gap-y-3
                    text-sm
                    text-slate-500
                "
            >


                <span
                    class="
                        flex
                        items-center
                        gap-2
                    "
                >

                    <svg
                        class="
                            w-4
                            h-4
                            text-emerald-500
                        "
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />

                    </svg>

                    Verified doctors

                </span>



                <span
                    class="
                        flex
                        items-center
                        gap-2
                    "
                >

                    <svg
                        class="
                            w-4
                            h-4
                            text-emerald-500
                        "
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />

                    </svg>

                    Easy appointments

                </span>



                <span
                    class="
                        flex
                        items-center
                        gap-2
                    "
                >

                    <svg
                        class="
                            w-4
                            h-4
                            text-emerald-500
                        "
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />

                    </svg>

                    Patient-focused care

                </span>


            </div>


        </div>



        {{-- Hero Visual --}}

        <div
            class="
                relative
                hidden
                lg:flex
                items-center
                justify-center
                min-h-[430px]
            "
        >


            <div
                class="
                    absolute
                    w-80
                    h-80
                    rounded-full
                    bg-gradient-to-br
                    from-emerald-100
                    to-sky-100
                "
            ></div>



            <div
                class="
                    relative
                    z-10
                    w-64
                    h-64
                    rounded-[3rem]
                    bg-gradient-to-br
                    from-emerald-600
                    to-sky-400
                    shadow-2xl
                    shadow-emerald-500/20
                    flex
                    items-center
                    justify-center
                "
            >


                <svg
                    class="
                        w-32
                        h-32
                        text-white
                    "
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >

                    <circle
                        cx="12"
                        cy="7"
                        r="4"
                        stroke-width="1.3"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-width="1.3"
                        d="M5 21c0-4.2 3-7 7-7s7 2.8 7 7"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-width="1.3"
                        d="M8 15v2m8-2v2"
                    />

                </svg>


            </div>



            {{-- Floating Card 1 --}}

            <div
                class="
                    absolute
                    top-12
                    left-1
                    bg-white
                    rounded-2xl
                    shadow-xl
                    border
                    border-slate-100
                    p-4
                    w-48
                    z-20
                "
            >

                <div class="flex items-center gap-3">

                    <span
                        class="
                            w-10
                            h-10
                            rounded-xl
                            bg-emerald-50
                            text-emerald-600
                            flex
                            items-center
                            justify-center
                        "
                    >

                        <svg
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M5 13l4 4L19 7"
                            />

                        </svg>

                    </span>


                    <div>

                        <p
                            class="
                                font-display
                                font-bold
                                text-sm
                                text-slate-900
                            "
                        >
                            Trusted Care
                        </p>

                        <p
                            class="
                                text-xs
                                text-slate-400
                                mt-0.5
                            "
                        >
                            Qualified specialists
                        </p>

                    </div>

                </div>

            </div>



            {{-- Floating Card 2 --}}

            <div
                class="
                    absolute
                    bottom-12
                    right-0
                    bg-white
                    rounded-2xl
                    shadow-xl
                    border
                    border-slate-100
                    p-4
                    w-52
                    z-20
                "
            >

                <div class="flex items-center gap-3">

                    <span
                        class="
                            w-10
                            h-10
                            rounded-xl
                            bg-sky-50
                            text-sky-500
                            flex
                            items-center
                            justify-center
                        "
                    >

                        <svg
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.7"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />

                        </svg>

                    </span>


                    <div>

                        <p
                            class="
                                font-display
                                font-bold
                                text-sm
                                text-slate-900
                            "
                        >
                            Easy Booking
                        </p>

                        <p
                            class="
                                text-xs
                                text-slate-400
                                mt-0.5
                            "
                        >
                            Find & book doctors
                        </p>

                    </div>

                </div>

            </div>


        </div>


    </div>


</section>



{{-- ============================================================ --}}
{{-- 3. SURGICAL SPECIALTIES                                     --}}
{{-- ============================================================ --}}

<section
    id="specialties"
    class="
        bg-slate-50/70
        py-16
        px-6
    "
>


    <div class="max-w-6xl mx-auto">


        <div
            class="
                flex
                flex-col
                sm:flex-row
                sm:items-end
                sm:justify-between
                gap-4
                mb-10
            "
        >


            <div>


                <span
                    class="
                        text-xs
                        uppercase
                        tracking-[0.18em]
                        font-bold
                        text-emerald-600
                    "
                >
                    Surgical Specialties
                </span>


                <h2
                    class="
                        font-display
                        text-2xl
                        md:text-3xl
                        font-extrabold
                        text-slate-900
                        mt-2
                    "
                >

                    Find care for your surgical needs

                </h2>


                <p
                    class="
                        text-slate-500
                        mt-2
                        text-sm
                        sm:text-base
                    "
                >

                    Explore common surgical specialties and
                    connect with a suitable doctor.

                </p>


            </div>



            <a
                href="{{ route('doctors.index') }}"
                class="
                    shrink-0
                    inline-flex
                    items-center
                    justify-center
                    border-2
                    border-emerald-600
                    text-emerald-600
                    hover:bg-emerald-600
                    hover:text-white
                    font-semibold
                    text-sm
                    px-6
                    py-2.5
                    rounded-full
                    transition-colors
                "
            >

                View All Doctors

            </a>


        </div>



        <div
            class="
                grid
                grid-cols-1
                sm:grid-cols-2
                lg:grid-cols-3
                gap-6
            "
        >


            {{-- GENERAL SURGERY --}}

            <a
                href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                @guest
                    @click.prevent="showAuthModal = true"
                @endguest
                class="
                    group
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    hover:-translate-y-1.5
                    hover:shadow-xl
                    hover:border-emerald-200
                    transition-all
                    duration-300
                "
            >

                <span
                    class="
                        w-12
                        h-12
                        rounded-xl
                        bg-emerald-50
                        text-emerald-600
                        flex
                        items-center
                        justify-center
                        mb-5
                        group-hover:bg-emerald-100
                        transition-colors
                    "
                >

                    <svg
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-width="1.6"
                            d="M12 3v18M5 10h14"
                        />

                    </svg>

                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    General Surgery
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Surgical care for abdominal, digestive
                    and other common conditions.

                </p>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1
                        mt-5
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-emerald-600
                    "
                >

                    Find specialist →

                </span>

            </a>



            {{-- ORTHOPAEDIC --}}

            <a
                href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                @guest
                    @click.prevent="showAuthModal = true"
                @endguest
                class="
                    group
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    hover:-translate-y-1.5
                    hover:shadow-xl
                    hover:border-sky-200
                    transition-all
                    duration-300
                "
            >

                <span
                    class="
                        w-12
                        h-12
                        rounded-xl
                        bg-sky-50
                        text-sky-500
                        flex
                        items-center
                        justify-center
                        mb-5
                        group-hover:bg-sky-100
                        transition-colors
                    "
                >

                    <svg
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-width="1.6"
                            d="M7 5l10 14"
                        />

                        <circle
                            cx="6"
                            cy="4"
                            r="2"
                            stroke-width="1.6"
                        />

                        <circle
                            cx="18"
                            cy="20"
                            r="2"
                            stroke-width="1.6"
                        />

                    </svg>

                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Orthopaedic Surgery
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Care for bones, joints, fractures,
                    injuries and musculoskeletal conditions.

                </p>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1
                        mt-5
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-sky-500
                    "
                >

                    Find specialist →

                </span>

            </a>



            {{-- CARDIAC --}}

            <a
                href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                @guest
                    @click.prevent="showAuthModal = true"
                @endguest
                class="
                    group
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    hover:-translate-y-1.5
                    hover:shadow-xl
                    hover:border-rose-200
                    transition-all
                    duration-300
                "
            >

                <span
                    class="
                        w-12
                        h-12
                        rounded-xl
                        bg-rose-50
                        text-rose-500
                        flex
                        items-center
                        justify-center
                        mb-5
                        group-hover:bg-rose-100
                        transition-colors
                    "
                >

                    <svg
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.6"
                            d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 00-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 000-7.8z"
                        />

                    </svg>

                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Cardiac Surgery
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Specialist surgical care for heart
                    and cardiovascular conditions.

                </p>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1
                        mt-5
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-rose-500
                    "
                >

                    Find specialist →

                </span>

            </a>



            {{-- ENT --}}

            <a
                href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                @guest
                    @click.prevent="showAuthModal = true"
                @endguest
                class="
                    group
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    hover:-translate-y-1.5
                    hover:shadow-xl
                    hover:border-violet-200
                    transition-all
                    duration-300
                "
            >

                <span
                    class="
                        w-12
                        h-12
                        rounded-xl
                        bg-violet-50
                        text-violet-600
                        flex
                        items-center
                        justify-center
                        mb-5
                        group-hover:bg-violet-100
                        transition-colors
                    "
                >

                    <svg
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.6"
                            d="M12 3a7 7 0 017 7c0 4.5-4 5-4 9"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-width="1.6"
                            d="M15 21a3 3 0 01-3-3"
                        />

                    </svg>

                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    ENT Surgery
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Treatment for ear, nose, throat,
                    sinus and related conditions.

                </p>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1
                        mt-5
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-violet-600
                    "
                >

                    Find specialist →

                </span>

            </a>



            {{-- GYNAECOLOGY --}}

            <a
                href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                @guest
                    @click.prevent="showAuthModal = true"
                @endguest
                class="
                    group
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    hover:-translate-y-1.5
                    hover:shadow-xl
                    hover:border-pink-200
                    transition-all
                    duration-300
                "
            >

                <span
                    class="
                        w-12
                        h-12
                        rounded-xl
                        bg-pink-50
                        text-pink-600
                        flex
                        items-center
                        justify-center
                        mb-5
                        group-hover:bg-pink-100
                        transition-colors
                    "
                >

                    <svg
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <circle
                            cx="12"
                            cy="8"
                            r="4"
                            stroke-width="1.6"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-width="1.6"
                            d="M12 12v9M8 18h8"
                        />

                    </svg>

                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Gynaecological Surgery
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Specialist surgical care for women's
                    reproductive health conditions.

                </p>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1
                        mt-5
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-pink-600
                    "
                >

                    Find specialist →

                </span>

            </a>



            {{-- UROLOGY --}}

            <a
                href="{{ auth()->check() ? route('doctors.index') : '#' }}"
                @guest
                    @click.prevent="showAuthModal = true"
                @endguest
                class="
                    group
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    hover:-translate-y-1.5
                    hover:shadow-xl
                    hover:border-amber-200
                    transition-all
                    duration-300
                "
            >

                <span
                    class="
                        w-12
                        h-12
                        rounded-xl
                        bg-amber-50
                        text-amber-600
                        flex
                        items-center
                        justify-center
                        mb-5
                        group-hover:bg-amber-100
                        transition-colors
                    "
                >

                    <svg
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-width="1.6"
                            d="M7 3c-3 2-4 6-2 9 1 2 3 3 5 2M17 3c3 2 4 6 2 9-1 2-3 3-5 2"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-width="1.6"
                            d="M10 14v7M14 14v7"
                        />

                    </svg>

                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Urological Surgery
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Surgical assessment and treatment
                    related to urinary system conditions.

                </p>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1
                        mt-5
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-amber-600
                    "
                >

                    Find specialist →

                </span>

            </a>


        </div>


    </div>


</section>



{{-- ============================================================ --}}
{{-- 4. HOW SURGICAL CARE WORKS                                  --}}
{{-- ============================================================ --}}

<section class="py-16 px-6">


    <div class="max-w-6xl mx-auto">


        <div class="text-center max-w-2xl mx-auto mb-12">


            <span
                class="
                    text-xs
                    uppercase
                    tracking-[0.18em]
                    font-bold
                    text-sky-500
                "
            >
                Simple Care Journey
            </span>


            <h2
                class="
                    font-display
                    text-2xl
                    md:text-3xl
                    font-extrabold
                    text-slate-900
                    mt-2
                "
            >

                From consultation to treatment

            </h2>


            <p
                class="
                    text-slate-500
                    mt-3
                    leading-relaxed
                "
            >

                MediCare24 helps you find the right specialist
                and understand the basic steps involved in
                your surgical care journey.

            </p>


        </div>



        <div
            class="
                grid
                grid-cols-1
                sm:grid-cols-2
                lg:grid-cols-4
                gap-6
            "
        >


            {{-- STEP 1 --}}

            <div
                class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    shadow-sm
                "
            >

                <span
                    class="
                        w-10
                        h-10
                        rounded-xl
                        bg-emerald-600
                        text-white
                        font-bold
                        flex
                        items-center
                        justify-center
                        mb-5
                    "
                >
                    1
                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Choose Specialty
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Select the surgical area most closely
                    related to your condition.

                </p>

            </div>



            {{-- STEP 2 --}}

            <div
                class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    shadow-sm
                "
            >

                <span
                    class="
                        w-10
                        h-10
                        rounded-xl
                        bg-sky-500
                        text-white
                        font-bold
                        flex
                        items-center
                        justify-center
                        mb-5
                    "
                >
                    2
                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Find a Doctor
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Browse available specialists and select
                    a doctor for consultation.

                </p>

            </div>



            {{-- STEP 3 --}}

            <div
                class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    shadow-sm
                "
            >

                <span
                    class="
                        w-10
                        h-10
                        rounded-xl
                        bg-violet-500
                        text-white
                        font-bold
                        flex
                        items-center
                        justify-center
                        mb-5
                    "
                >
                    3
                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Consultation
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Discuss symptoms, diagnosis and possible
                    treatment options with the doctor.

                </p>

            </div>



            {{-- STEP 4 --}}

            <div
                class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-100
                    p-6
                    shadow-sm
                "
            >

                <span
                    class="
                        w-10
                        h-10
                        rounded-xl
                        bg-amber-500
                        text-white
                        font-bold
                        flex
                        items-center
                        justify-center
                        mb-5
                    "
                >
                    4
                </span>


                <h3
                    class="
                        font-display
                        font-bold
                        text-slate-900
                    "
                >
                    Treatment Plan
                </h3>


                <p
                    class="
                        text-sm
                        text-slate-500
                        mt-2
                        leading-relaxed
                    "
                >

                    Your medical team determines suitable
                    next steps after clinical evaluation.

                </p>

            </div>


        </div>


    </div>


</section>



{{-- ============================================================ --}}
{{-- 5. WHY MEDICARE24                                           --}}
{{-- ============================================================ --}}

<section
    class="
        bg-gradient-to-r
        from-emerald-600
        to-sky-500
        py-16
        px-6
    "
>


    <div
        class="
            max-w-6xl
            mx-auto
            grid
            lg:grid-cols-2
            gap-12
            items-center
        "
    >


        <div>


            <span
                class="
                    inline-flex
                    bg-white/15
                    text-white
                    rounded-full
                    px-4
                    py-1.5
                    text-xs
                    font-semibold
                "
            >

                Why MediCare24?

            </span>


            <h2
                class="
                    font-display
                    text-3xl
                    md:text-4xl
                    font-extrabold
                    text-white
                    mt-4
                    leading-tight
                "
            >

                Find specialist care with confidence

            </h2>


            <p
                class="
                    text-white/80
                    mt-4
                    leading-relaxed
                    max-w-xl
                "
            >

                MediCare24 makes it easier to discover doctors,
                book appointments and manage your healthcare
                journey in one secure platform.

            </p>


        </div>



        <div
            class="
                grid
                grid-cols-1
                sm:grid-cols-2
                gap-4
            "
        >


            <div
                class="
                    bg-white/10
                    backdrop-blur
                    border
                    border-white/15
                    rounded-2xl
                    p-5
                    text-white
                "
            >

                <div
                    class="
                        text-2xl
                        font-display
                        font-extrabold
                    "
                >
                    ✓
                </div>

                <div class="font-bold mt-2">
                    Verified Doctors
                </div>

                <div
                    class="
                        text-sm
                        text-white/70
                        mt-1
                    "
                >
                    Connect with registered medical professionals.
                </div>

            </div>



            <div
                class="
                    bg-white/10
                    backdrop-blur
                    border
                    border-white/15
                    rounded-2xl
                    p-5
                    text-white
                "
            >

                <div
                    class="
                        text-2xl
                        font-display
                        font-extrabold
                    "
                >
                    24/7
                </div>

                <div class="font-bold mt-2">
                    Digital Access
                </div>

                <div
                    class="
                        text-sm
                        text-white/70
                        mt-1
                    "
                >
                    Access your healthcare services online.
                </div>

            </div>



            <div
                class="
                    bg-white/10
                    backdrop-blur
                    border
                    border-white/15
                    rounded-2xl
                    p-5
                    text-white
                "
            >

                <div
                    class="
                        text-2xl
                        font-display
                        font-extrabold
                    "
                >
                    Fast
                </div>

                <div class="font-bold mt-2">
                    Easy Booking
                </div>

                <div
                    class="
                        text-sm
                        text-white/70
                        mt-1
                    "
                >
                    Search and schedule appointments quickly.
                </div>

            </div>



            <div
                class="
                    bg-white/10
                    backdrop-blur
                    border
                    border-white/15
                    rounded-2xl
                    p-5
                    text-white
                "
            >

                <div
                    class="
                        text-2xl
                        font-display
                        font-extrabold
                    "
                >
                    🔒
                </div>

                <div class="font-bold mt-2">
                    Secure Care
                </div>

                <div
                    class="
                        text-sm
                        text-white/70
                        mt-1
                    "
                >
                    Your healthcare information is handled securely.
                </div>

            </div>


        </div>


    </div>


</section>



{{-- ============================================================ --}}
{{-- 6. MEDICAL NOTICE                                            --}}
{{-- ============================================================ --}}

<section
    class="
        py-12
        px-6
        bg-white
    "
>


    <div
        class="
            max-w-6xl
            mx-auto
            flex
            flex-col
            sm:flex-row
            gap-4
            items-start
            bg-amber-50
            border
            border-amber-200
            rounded-2xl
            p-6
        "
    >


        <span
            class="
                w-11
                h-11
                rounded-xl
                bg-amber-100
                text-amber-600
                flex
                items-center
                justify-center
                shrink-0
            "
        >

            <svg
                class="w-5 h-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.8"
                    d="M12 9v3.75m0 3.75h.008M12 3l9 16.5H3L12 3z"
                />

            </svg>

        </span>



        <div>


            <h3
                class="
                    font-display
                    font-bold
                    text-slate-900
                "
            >
                Medical Information Notice
            </h3>


            <p
                class="
                    text-sm
                    text-slate-600
                    mt-1
                    leading-relaxed
                "
            >

                Surgical treatment should only be considered
                after evaluation by an appropriately qualified
                healthcare professional. This page helps users
                explore specialties and connect with suitable
                medical professionals.

            </p>


        </div>


    </div>


</section>



{{-- ============================================================ --}}
{{-- 7. FOOTER                                                    --}}
{{-- ============================================================ --}}

<footer
    class="
        bg-slate-900
        text-slate-400
        pt-14
        pb-8
        px-6
    "
>


    <div class="max-w-6xl mx-auto">


        {{-- Emergency Banner --}}

        <div
            class="
                flex
                items-center
                gap-3
                bg-red-500/10
                border
                border-red-500/20
                text-red-300
                rounded-xl
                px-4
                py-3
                text-sm
                font-medium
                mb-12
            "
        >

            <svg
                class="w-5 h-5 shrink-0"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.8"
                    d="M12 9v3.75m0 3.75h.008M12 3l9 16.5H3L12 3z"
                />

            </svg>


            In case of medical emergency, dial

            <span class="font-bold text-red-200">
                1990
            </span>

            immediately.

        </div>



        <div
            class="
                grid
                grid-cols-2
                md:grid-cols-4
                gap-10
                mb-12
            "
        >


            {{-- Brand --}}

            <div class="col-span-2 md:col-span-1">


                <div
                    class="
                        flex
                        items-center
                        gap-2.5
                        mb-4
                    "
                >

                    <span
                        class="
                            w-8
                            h-8
                            rounded-lg
                            bg-gradient-to-br
                            from-emerald-600
                            to-sky-400
                            flex
                            items-center
                            justify-center
                        "
                    >

                        <svg
                            class="w-4 h-4 text-white"
                            viewBox="0 0 24 24"
                            fill="none"
                        >

                            <path
                                d="
                                    M12 2
                                    C9 2 6.5 4.5 6.5 7.5
                                    C6.5 11 9 13 12 16
                                    C15 13 17.5 11 17.5 7.5
                                    C17.5 4.5 15 2 12 2Z
                                "
                                fill="currentColor"
                            />

                        </svg>

                    </span>


                    <span
                        class="
                            font-display
                            font-bold
                            text-white
                            text-base
                        "
                    >
                        MediCare24
                    </span>

                </div>


                <p class="text-sm leading-relaxed">

                    Medical appointment scheduling software
                    for doctors, clinics and patients.

                </p>

            </div>



            {{-- Patients --}}

            <div>

                <h4
                    class="
                        text-white
                        font-semibold
                        text-sm
                        mb-4
                    "
                >
                    For Patients
                </h4>


                <ul class="space-y-2.5 text-sm">

                    <li>

                        <a
                            href="{{ route('doctors.index') }}"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Find Doctors
                        </a>

                    </li>


                    <li>

                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Video Consult
                        </a>

                    </li>


                    <li>

                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Lab Tests
                        </a>

                    </li>


                    <li>

                        <a
                            href="{{ route('services.surgeries') }}"
                            class="
                                text-white
                                font-medium
                            "
                        >
                            Surgeries
                        </a>

                    </li>

                </ul>

            </div>



            {{-- Providers --}}

            <div>

                <h4
                    class="
                        text-white
                        font-semibold
                        text-sm
                        mb-4
                    "
                >
                    For Providers
                </h4>


                <ul class="space-y-2.5 text-sm">

                    <li>
                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            List Your Practice
                        </a>
                    </li>

                    <li>
                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Clinic Dashboard
                        </a>
                    </li>

                    <li>
                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            API & Integrations
                        </a>
                    </li>

                </ul>

            </div>



            {{-- Company --}}

            <div>

                <h4
                    class="
                        text-white
                        font-semibold
                        text-sm
                        mb-4
                    "
                >
                    Company
                </h4>


                <ul class="space-y-2.5 text-sm">

                    <li>
                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Security & Help
                        </a>
                    </li>

                    <li>
                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Privacy Policy
                        </a>
                    </li>

                    <li>
                        <a
                            href="#"
                            class="
                                hover:text-white
                                transition-colors
                            "
                        >
                            Contact Us
                        </a>
                    </li>

                </ul>

            </div>


        </div>



        <div
            class="
                border-t
                border-slate-800
                pt-6
                flex
                flex-col
                sm:flex-row
                items-center
                justify-between
                gap-3
                text-xs
            "
        >

            <span>
                &copy; {{ date('Y') }} MediCare24.
                All rights reserved.
            </span>


            <span>
                Made for doctors & clinics worldwide.
            </span>

        </div>


    </div>


</footer>



{{-- ============================================================ --}}
{{-- AUTH REQUIRED MODAL                                         --}}
{{-- ============================================================ --}}

<div
    x-show="showAuthModal"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="
        fixed
        inset-0
        z-[100]
        flex
        items-center
        justify-center
        px-4
    "
    @keydown.escape.window="showAuthModal = false"
>


    {{-- Backdrop --}}

    <div
        class="
            absolute
            inset-0
            bg-slate-900/60
            backdrop-blur-sm
        "
        @click="showAuthModal = false"
    ></div>



    {{-- Modal --}}

    <div
        x-show="showAuthModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="
            relative
            bg-white
            rounded-2xl
            shadow-2xl
            shadow-slate-900/20
            w-full
            max-w-sm
            p-8
            text-center
        "
    >


        <button
            @click="showAuthModal = false"
            class="
                absolute
                top-4
                right-4
                w-8
                h-8
                flex
                items-center
                justify-center
                rounded-full
                text-slate-400
                hover:text-slate-600
                hover:bg-slate-100
                transition-colors
            "
            aria-label="Close"
        >

            <svg
                class="w-4 h-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                />

            </svg>

        </button>



        <span
            class="
                inline-flex
                items-center
                justify-center
                w-14
                h-14
                rounded-2xl
                bg-gradient-to-br
                from-emerald-50
                to-sky-50
                border
                border-slate-100
                mb-5
            "
        >

            <svg
                class="w-7 h-7 text-emerald-600"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.6"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                />

            </svg>

        </span>



        <h2
            class="
                font-display
                text-xl
                font-extrabold
                text-slate-900
            "
        >
            Sign in to continue
        </h2>



        <p
            class="
                text-slate-500
                text-sm
                mt-2
                leading-relaxed
            "
        >

            Create a free account or sign in to
            find specialists, book appointments,
            and manage your healthcare.

        </p>



        <div
            class="
                flex
                flex-col
                gap-3
                mt-7
            "
        >


            <a
                href="{{ route('login') }}"
                class="
                    w-full
                    bg-emerald-600
                    hover:bg-emerald-700
                    text-white
                    font-semibold
                    text-sm
                    py-3
                    rounded-xl
                    shadow-md
                    shadow-emerald-600/20
                    transition-all
                "
            >

                Sign In

            </a>



            <a
                href="{{ route('register') }}"
                class="
                    w-full
                    border
                    border-slate-200
                    hover:border-emerald-300
                    hover:bg-emerald-50/50
                    text-slate-700
                    font-semibold
                    text-sm
                    py-3
                    rounded-xl
                    transition-all
                "
            >

                Create Free Account

            </a>


        </div>



        <p
            class="
                flex
                items-center
                justify-center
                gap-1.5
                text-[11px]
                text-slate-400
                mt-5
            "
        >

            <svg
                class="
                    w-3.5
                    h-3.5
                    text-emerald-500
                "
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622"
                />

            </svg>

            Secure access · No credit card required

        </p>


    </div>


</div>


</body>
</html>e py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-400">
            <p>&copy; {{ date('Y') }} MediCare24 · Family Care Clinic Surgical &amp; Daycare Services. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>

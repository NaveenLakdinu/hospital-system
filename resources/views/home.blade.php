<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare24 — Find Doctors, Book Appointments &amp; Consult Online</title>

    {{--
        This file assumes a standard Laravel Breeze + Vite + Tailwind setup, where
        resources/css/app.css already contains the @tailwind base/components/utilities
        directives, and resources/js/app.js already boots Alpine.js (Breeze's default).
        If your project doesn't have Alpine yet, add:
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased" x-data="{ mobileOpen: false, showAuthModal: false }">

    {{-- Clinic Emergency / Holiday Announcement Banner --}}
    @php
        $announcementEnabled = \App\Models\ClinicSetting::getValue('announcement_enabled') === '1';
        $announcementMessage = \App\Models\ClinicSetting::getValue('announcement_message');
    @endphp

    @if($announcementEnabled && !empty($announcementMessage))
        <div class="bg-gradient-to-r from-amber-500 via-amber-600 to-amber-500 text-white text-xs sm:text-sm font-semibold py-2.5 px-4 shadow-sm relative z-50">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 mx-auto text-center">
                    <span class="w-2 h-2 rounded-full bg-white animate-ping flex-shrink-0"></span>
                    <span>{{ $announcementMessage }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- ============================================================ --}}
    {{-- 1. STICKY NAVIGATION                                          --}}
    {{-- ============================================================ --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-8">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-600 to-sky-400 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C9 2 6.5 4.5 6.5 7.5C6.5 11 9 13 12 16C15 13 17.5 11 17.5 7.5C17.5 4.5 15 2 12 2Z" fill="currentColor"/>
                    <path d="M4 15C4 19 7.5 22 12 22C16.5 22 20 19 20 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="font-display font-bold text-lg tracking-tight">
                Medi<span class="text-sky-400">Care</span>24
            </span>
        </a>

        {{-- Main links (desktop) --}}
        <ul class="hidden md:flex items-center gap-8 flex-1">
            <li><a href="{{ route('doctors.index') }}" class="text-sm font-medium text-slate-700 hover:text-emerald-600 transition-colors">Find Doctors</a></li>
            <li>
                <a href="{{ auth()->check() ? (\Illuminate\Support\Facades\Route::has('services.video-consult') ? route('services.video-consult') : route('doctors.index')) : '#' }}"
                   @guest @click.prevent="showAuthModal = true" @endguest
                   class="text-sm font-medium text-slate-700 hover:text-emerald-600 transition-colors">
                    Video Consult
                </a>
            </li>
            <li>
                <a href="{{ auth()->check() ? route('lab.index') : '#' }}"
                   @guest @click.prevent="showAuthModal = true" @endguest
                   class="text-sm font-medium text-slate-700 hover:text-emerald-600 transition-colors">
                    Lab Tests
                </a>
            </li>
            <li>
                <a href="{{ route('surgeries.index') }}"
                class="text-sm font-medium text-slate-700 hover:text-emerald-600 transition-colors">
                    Surgeries
                </a>
            </li>
            <li>
                <a href="{{ auth()->check() ? route('chatbot.index') : '#' }}"
                   @guest @click.prevent="showAuthModal = true" @endguest
                   class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-700 hover:text-emerald-600 transition-colors">
                    AI Chat Bot
                    <span class="relative inline-flex items-center">
                        <span class="absolute inline-flex h-full w-full rounded-full bg-sky-300 opacity-60 animate-ping"></span>
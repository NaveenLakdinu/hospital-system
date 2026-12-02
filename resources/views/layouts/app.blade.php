<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Fonts & Typography -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

        <style>
            body { font-family: 'Inter', sans-serif; }
            .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
            .scrollbar-hide::-webkit-scrollbar { display: none; }
            .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

            /* Prevent Bootstrap or third-party CSS from overriding Tailwind link resets on navigation */
            header a,
            header a:hover,
            header a:focus,
            .medicare-nav-header a,
            .medicare-nav-header a:hover,
            .medicare-nav-header a:focus {
                text-decoration: none !important;
            }
        </style>
    </head>
    <body class="bg-white text-slate-900 antialiased" x-data="{ mobileOpen: false, showAuthModal: false }">
        <div class="min-h-screen bg-gray-100">
            @include('layout.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>

@include('components.chatbot')
</body>
</html>

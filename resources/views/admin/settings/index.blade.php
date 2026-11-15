<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Clinic Settings &amp; Configuration · Family Care CAMS</title>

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
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/25 to-sky-50/30 min-h-screen text-slate-800 antialiased overflow-x-hidden"
      x-data="{
          activeTab: (new URLSearchParams(window.location.search).get('tab')) || '{{ request('tab', 'general') }}',
          setTab(tab) {
              this.activeTab = tab;
              const url = new URL(window.location);
              url.searchParams.set('tab', tab);
              window.history.replaceState({}, '', url);
          }
      }">

    {{-- Background Ambient Blobs --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob1 absolute -top-40 -right-40 w-[550px] h-[550px] rounded-full bg-gradient-to-br from-emerald-200/35 to-teal-100/30 blur-3xl"></div>
        <div class="blob2 absolute top-1/3 -left-36 w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-sky-200/30 to-blue-100/25 blur-3xl"></div>
        <div class="blob3 absolute -bottom-40 right-1/4 w-[600px] h-[600px] rounded-full bg-gradient-to-tl from-teal-100/35 to-emerald-200/25 blur-3xl"></div>
    </div>

    <div class="relative z-10 flex flex-col min-h-screen">
        {{-- App Content Container --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            {{-- Content will be rendered here --}}
        </main>
    </div>

</body>
</html>

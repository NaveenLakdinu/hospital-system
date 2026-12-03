@props(['portal'])

@php
    $doctorPortal = $portal === 'doctor';
    $dashboard = $portal.'.dashboard';
    $links = [
        ['Dashboard', $dashboard, '', 'house', $dashboard],
        [$doctorPortal ? 'My Profile' : 'My Profile & Triage', $portal.'.profile', '', 'person', $portal.'.profile*'],
        ['Patient Queue', $dashboard, '#patient-queue', 'queue', null],
    ];

    $contextSections = $doctorPortal ? [
        'doctor.consultation.show' => 'Consultation',
        'doctor.patient.history' => 'Patient History',
        'doctor.prescription.create' => 'Prescriptions',
        'doctor.prescription.summary' => 'Prescriptions',
    ] : [
        'nurse.vitals.create' => 'Vital Signs',
        'nurse.vitals.summary' => 'Vital Signs',
    ];

    $currentRoute = request()->route()->getName();
    if (isset($contextSections[$currentRoute])) {
        $links[] = [$contextSections[$currentRoute], $currentRoute, '', 'medical', $currentRoute];
    }

    if ($doctorPortal) {
        $links[] = ['Pharmacy Notes', 'doctor.prescribe.create', '', 'medical', 'doctor.prescribe.*'];
        $links[] = ['Working Hours', 'doctor.availability.edit', '', 'clock', 'doctor.availability.*'];
    } else {
        $links[] = ['Walk-In Registration', 'nurse.walkins.create', '', 'person', 'nurse.walkins.*'];
        $links[] = ['Lab Bookings', 'nurse.lab-bookings.index', '', 'medical', 'nurse.lab-bookings.*'];
    }

    $icons = [
        'house' => 'M3 10 12 3l9 7M5 9v12h14V9M10 21v-6h4v6',
        'person' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
        'queue' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01',
        'medical' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6ZM14 2v6h6M12 11v7m-3.5-3.5h7',
        'clock' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM12 6v6l4 2',
        'logout' => 'M10 17l5-5-5-5m5 5H3m11-9h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5',
    ];
@endphp

<aside class="staff-sidebar" aria-label="{{ ucfirst($portal) }} portal">
    <div class="staff-sidebar-brand">
        <span class="staff-sidebar-mark" aria-hidden="true">+</span>
        <div>
            <strong>MediCare<span>24</span></strong>
            <small>{{ ucfirst($portal) }} Portal</small>
        </div>
    </div>

    <details class="staff-sidebar-menu" open>
        <summary>Portal menu</summary>
        <nav aria-label="{{ ucfirst($portal) }} navigation">
            @foreach ($links as [$label, $name, $fragment, $icon, $activePattern])
                <a class="staff-sidebar-link" href="{{ route($name, isset($contextSections[$name]) ? request()->route()->parameters() : []).$fragment }}"
                   @if ($activePattern && request()->routeIs($activePattern)) aria-current="page" @endif>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $icons[$icon] }}"/>
                    </svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <form class="staff-sidebar-logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="staff-sidebar-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="{{ $icons['logout'] }}"/>
                </svg>
                Logout
            </button>
        </form>
    </details>
</aside>
<script>
    (() => {
        const menu = document.currentScript.previousElementSibling.querySelector('details');
        const desktop = window.matchMedia('(min-width: 1024px)');
        const syncMenu = () => { menu.open = desktop.matches; };
        syncMenu();
        desktop.addEventListener('change', syncMenu);
    })();
</script>

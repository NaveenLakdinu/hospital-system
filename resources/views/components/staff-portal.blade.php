@props(['portal'])

<div class="staff-portal">
    <x-staff-sidebar :portal="$portal" />
    <div class="staff-dashboard-content">
        {{ $slot }}
    </div>
</div>

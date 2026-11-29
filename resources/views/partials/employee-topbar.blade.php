@php
    $employeePageTitle = match (true) {
        request()->routeIs('employee.dashboard') => 'Dasbor',
        request()->routeIs('employee.rooms') => 'Daftar Ruangan',
        request()->routeIs('employee.bookings.create') => 'Formulir Pemesanan',
        request()->routeIs('employee.bookings.*') => 'Pemesanan Saya',
        request()->routeIs('employee.payments.create') => 'Konfirmasi Pembayaran',
        request()->routeIs('employee.payments.*') => 'Riwayat Pembayaran',
        request()->routeIs('employee.announcements.*') => 'Pengumuman',
        default => 'Ruang Kerja',
    };
@endphp

<header class="employee-topbar">
    <button class="employee-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#employeeSidebar" aria-controls="employeeSidebar" aria-label="Buka menu navigasi">
        <svg><use href="#employee-icon-menu"></use></svg>
    </button>
    <div class="employee-breadcrumb">
        <span>Ruang Kerja</span><span class="employee-breadcrumb-divider">/</span><strong>{{ $employeePageTitle }}</strong>
    </div>
    <div class="employee-topbar-user">
        <span class="employee-topbar-greeting">Halo, {{ Auth::user()->name }}</span>
        <span class="employee-avatar employee-avatar-small">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
    </div>
</header>

@php
    $adminPageTitle = match (true) {
        request()->routeIs('admin.dashboard') => 'Dasbor',
        request()->routeIs('admin.rooms.create') => 'Tambah Ruangan',
        request()->routeIs('admin.rooms.edit') => 'Ubah Ruangan',
        request()->routeIs('admin.rooms.*') => 'Manajemen Ruangan',
        request()->routeIs('admin.registrations*') => 'Verifikasi Pendaftaran',
        request()->routeIs('admin.bookings*') => 'Manajemen Pemesanan',
        request()->routeIs('admin.payments*') => 'Verifikasi Pembayaran',
        request()->routeIs('admin.announcements.create') => 'Tambah Pengumuman',
        request()->routeIs('admin.announcements.edit') => 'Ubah Pengumuman',
        request()->routeIs('admin.announcements.*') => 'Pengumuman',
        default => 'Ruang Kerja',
    };
@endphp

<header class="admin-topbar">
    <button class="admin-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu navigasi">
        <svg><use href="#icon-menu"></use></svg>
    </button>
    <div class="admin-breadcrumb">
        <span>Ruang Kerja</span><span class="admin-breadcrumb-divider">/</span><strong>{{ $adminPageTitle }}</strong>
    </div>
    <div class="admin-topbar-user">
        <span class="admin-topbar-greeting">Halo, {{ Auth::user()->name }}</span>
        <span class="admin-avatar admin-avatar-small">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
    </div>
</header>

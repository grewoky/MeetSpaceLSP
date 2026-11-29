<aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header admin-sidebar-mobile-header">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}" id="adminSidebarLabel">
            <x-meetspace-logo />
            <span class="admin-brand-copy">
                <span class="admin-brand-caption">PANEL ADMIN</span>
            </span>
        </a>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
    </div>

    <div class="admin-sidebar-content">
        <a class="admin-brand admin-brand-desktop" href="{{ route('admin.dashboard') }}">
            <x-meetspace-logo />
            <span class="admin-brand-copy">
                <span class="admin-brand-caption">PANEL ADMIN</span>
            </span>
        </a>

        <div class="admin-nav-label">RUANG KERJA</div>
        <nav class="admin-nav" aria-label="Navigasi utama">
            <a @class(['admin-nav-link', 'active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <svg><use href="#icon-grid"></use></svg><span>Dasbor</span>
            </a>
            <a @class(['admin-nav-link', 'active' => request()->routeIs('admin.rooms.*')]) href="{{ route('admin.rooms.index') }}" @if (request()->routeIs('admin.rooms.*')) aria-current="page" @endif>
                <svg><use href="#icon-door"></use></svg><span>Manajemen Ruangan</span>
            </a>
            <a @class(['admin-nav-link', 'active' => request()->routeIs('admin.bookings*')]) href="{{ route('admin.bookings') }}" @if (request()->routeIs('admin.bookings*')) aria-current="page" @endif>
                <svg><use href="#icon-calendar"></use></svg><span>Manajemen Pemesanan</span>
            </a>
        </nav>

        <div class="admin-nav-label admin-nav-label-spaced">PENGELOLAAN</div>
        <nav class="admin-nav" aria-label="Pengelolaan">
            <a @class(['admin-nav-link', 'active' => request()->routeIs('admin.registrations*')]) href="{{ route('admin.registrations') }}" @if (request()->routeIs('admin.registrations*')) aria-current="page" @endif>
                <svg><use href="#icon-users"></use></svg><span>Verifikasi Pendaftaran</span>
                @if (isset($pendingRegistrations) && $pendingRegistrations > 0)
                    <span class="admin-nav-badge">{{ $pendingRegistrations }}</span>
                @endif
            </a>
            <a @class(['admin-nav-link', 'active' => request()->routeIs('admin.payments*')]) href="{{ route('admin.payments') }}" @if (request()->routeIs('admin.payments*')) aria-current="page" @endif>
                <svg><use href="#icon-card"></use></svg><span>Verifikasi Pembayaran</span>
            </a>
            <a @class(['admin-nav-link', 'active' => request()->routeIs('admin.announcements.*')]) href="{{ route('admin.announcements.index') }}" @if (request()->routeIs('admin.announcements.*')) aria-current="page" @endif>
                <svg><use href="#icon-megaphone"></use></svg><span>Pengumuman</span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <div class="admin-user">
                <span class="admin-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                <span class="admin-user-copy">
                    <span class="admin-user-name">{{ Auth::user()->name }}</span>
                    <span class="admin-user-role">Admin</span>
                </span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-logout">
                    <svg><use href="#icon-logout"></use></svg><span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

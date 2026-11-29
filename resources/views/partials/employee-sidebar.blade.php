<aside class="offcanvas-lg offcanvas-start employee-sidebar" tabindex="-1" id="employeeSidebar" aria-labelledby="employeeSidebarLabel">
    <div class="offcanvas-header employee-sidebar-mobile-header">
        <a class="employee-brand" href="{{ route('employee.dashboard') }}" id="employeeSidebarLabel">
            <x-meetspace-logo />
            <span class="employee-brand-copy">
                <span class="employee-brand-caption">RUANG KERJA</span>
            </span>
        </a>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#employeeSidebar" aria-label="Tutup menu"></button>
    </div>

    <div class="employee-sidebar-content">
        <a class="employee-brand employee-brand-desktop" href="{{ route('employee.dashboard') }}">
            <x-meetspace-logo />
            <span class="employee-brand-copy">
                <span class="employee-brand-caption">RUANG KERJA</span>
            </span>
        </a>

        <div class="employee-nav-label">MENU UTAMA</div>
        <nav class="employee-nav" aria-label="Navigasi utama">
            <a @class(['employee-nav-link', 'active' => request()->routeIs('employee.dashboard')]) href="{{ route('employee.dashboard') }}" @if (request()->routeIs('employee.dashboard')) aria-current="page" @endif>
                <svg><use href="#employee-icon-grid"></use></svg><span>Dasbor</span>
            </a>
            <a @class(['employee-nav-link', 'active' => request()->routeIs('employee.rooms')]) href="{{ route('employee.rooms') }}" @if (request()->routeIs('employee.rooms')) aria-current="page" @endif>
                <svg><use href="#employee-icon-door"></use></svg><span>Daftar Ruangan</span>
            </a>
            <a @class(['employee-nav-link', 'active' => request()->routeIs('employee.bookings.*')]) href="{{ route('employee.bookings.index') }}" @if (request()->routeIs('employee.bookings.*')) aria-current="page" @endif>
                <svg><use href="#employee-icon-calendar"></use></svg><span>Pemesanan Saya</span>
            </a>
            <a @class(['employee-nav-link', 'active' => request()->routeIs('employee.payments.*')]) href="{{ route('employee.payments.index') }}" @if (request()->routeIs('employee.payments.*')) aria-current="page" @endif>
                <svg><use href="#employee-icon-card"></use></svg><span>Pembayaran</span>
            </a>
            <a @class(['employee-nav-link', 'active' => request()->routeIs('employee.announcements.*')]) href="{{ route('employee.announcements.index') }}" @if (request()->routeIs('employee.announcements.*')) aria-current="page" @endif>
                <svg><use href="#employee-icon-megaphone"></use></svg><span>Pengumuman</span>
            </a>
        </nav>

        <div class="employee-sidebar-footer">
            <div class="employee-user">
                <span class="employee-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                <span class="employee-user-copy">
                    <span class="employee-user-name">{{ Auth::user()->name }}</span>
                    <span class="employee-user-role">Karyawan</span>
                </span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="employee-logout">
                    <svg><use href="#employee-icon-logout"></use></svg><span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary ms-app-navbar">
    <div class="container-xl">
        <a class="navbar-brand ms-brand" href="{{ route('employee.dashboard') }}">
            <img src="{{ asset('images/LogoMeetSpace.png') }}" class="ms-brand-logo ms-brand-logo-dark" alt="MeetSpace">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#employeeNavigation" aria-controls="employeeNavigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="employeeNavigation">
            <div class="navbar-nav ms-lg-4 me-auto">
                <a class="nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('employee.rooms') ? 'active' : '' }}" href="{{ route('employee.rooms') }}">Ruangan</a>
                <a class="nav-link {{ request()->routeIs('employee.bookings.*') ? 'active' : '' }}" href="{{ route('employee.bookings.index') }}">Pemesanan</a>
                <a class="nav-link {{ request()->routeIs('employee.payments.*') ? 'active' : '' }}" href="{{ route('employee.payments.index') }}">Pembayaran</a>
                <a class="nav-link {{ request()->routeIs('employee.announcements.*') ? 'active' : '' }}" href="{{ route('employee.announcements.index') }}">Pengumuman</a>
            </div>

            <div class="ms-user-menu">
                <span class="ms-user-name">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>

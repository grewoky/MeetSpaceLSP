<nav class="navbar navbar-expand-lg navbar-dark bg-primary ms-app-navbar">
    <div class="container-xl">
        <a class="navbar-brand ms-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/LogoMeetSpace.png') }}" class="ms-brand-logo ms-brand-logo-dark" alt="MeetSpace">
            <small>ADMIN</small>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavigation" aria-controls="adminNavigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavigation">
            <div class="navbar-nav ms-lg-4 me-auto">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}">Ruangan</a>
                <a class="nav-link {{ request()->routeIs('admin.registrations*') ? 'active' : '' }}" href="{{ route('admin.registrations') }}">Pendaftaran</a>
                <a class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings') }}">Booking</a>
                <a class="nav-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}" href="{{ route('admin.payments') }}">Pembayaran</a>
                <a class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}" href="{{ route('admin.announcements.index') }}">Pengumuman</a>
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

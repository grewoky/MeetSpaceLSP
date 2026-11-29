<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>Dashboard Karyawan | MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <svg class="employee-icon-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="employee-icon-grid" viewBox="0 0 24 24">
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"></rect>
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.5"></rect>
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5"></rect>
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.5"></rect>
        </symbol>
        <symbol id="employee-icon-door" viewBox="0 0 24 24">
            <path d="M4 21h16M6 21V4.5a1 1 0 0 1 .8-1l10-2A1 1 0 0 1 18 2.5V21"></path>
            <path d="M14 12h.01"></path>
        </symbol>
        <symbol id="employee-icon-calendar" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
            <path d="M16 3v4M8 3v4M3 11h18"></path>
        </symbol>
        <symbol id="employee-icon-card" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
            <path d="M3 10h18M7 15h3"></path>
        </symbol>
        <symbol id="employee-icon-megaphone" viewBox="0 0 24 24">
            <path d="m3 11 18-5v12L3 13v-2Z"></path>
            <path d="M11.6 15.4 13 21l-4-1-1.6-6.1M21 12h.01"></path>
        </symbol>
        <symbol id="employee-icon-arrow" viewBox="0 0 24 24">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
        </symbol>
        <symbol id="employee-icon-menu" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"></path>
        </symbol>
        <symbol id="employee-icon-logout" viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5M15 12H3"></path>
            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
        </symbol>
        <symbol id="employee-icon-user" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
        </symbol>
    </svg>

    <div class="employee-shell d-lg-flex">
        <aside class="offcanvas-lg offcanvas-start employee-sidebar" tabindex="-1" id="employeeSidebar" aria-labelledby="employeeSidebarLabel">
            <div class="offcanvas-header employee-sidebar-mobile-header">
                <a class="employee-brand" href="{{ route('employee.dashboard') }}" id="employeeSidebarLabel">
                    <span class="ms-dashboard-brand-mark"><img src="{{ asset('images/LogoMeetSpace.png') }}" alt="MeetSpace"></span>
                    <span class="employee-brand-copy">
                        <span class="employee-brand-caption">WORKSPACE</span>
                    </span>
                </a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#employeeSidebar" aria-label="Tutup menu"></button>
            </div>

            <div class="employee-sidebar-content">
                <a class="employee-brand employee-brand-desktop" href="{{ route('employee.dashboard') }}">
                    <span class="ms-dashboard-brand-mark"><img src="{{ asset('images/LogoMeetSpace.png') }}" alt="MeetSpace"></span>
                    <span class="employee-brand-copy">
                        <span class="employee-brand-caption">WORKSPACE</span>
                    </span>
                </a>

                <div class="employee-nav-label">MENU UTAMA</div>
                <nav class="employee-nav" aria-label="Navigasi utama">
                    <a class="employee-nav-link active" href="{{ route('employee.dashboard') }}" aria-current="page">
                        <svg><use href="#employee-icon-grid"></use></svg><span>Dashboard</span>
                    </a>
                    <a class="employee-nav-link" href="{{ route('employee.rooms') }}">
                        <svg><use href="#employee-icon-door"></use></svg><span>Daftar Ruangan</span>
                    </a>
                    <a class="employee-nav-link" href="{{ route('employee.bookings.index') }}">
                        <svg><use href="#employee-icon-calendar"></use></svg><span>Pemesanan Saya</span>
                    </a>
                    <a class="employee-nav-link" href="{{ route('employee.payments.index') }}">
                        <svg><use href="#employee-icon-card"></use></svg><span>Pembayaran</span>
                    </a>
                    <a class="employee-nav-link" href="{{ route('employee.announcements.index') }}">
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

        <div class="employee-main">
            <header class="employee-topbar">
                <button class="employee-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#employeeSidebar" aria-controls="employeeSidebar" aria-label="Buka menu navigasi">
                    <svg><use href="#employee-icon-menu"></use></svg>
                </button>
                <div class="employee-breadcrumb">
                    <span>Workspace</span><span class="employee-breadcrumb-divider">/</span><strong>Dashboard</strong>
                </div>
                <div class="employee-topbar-user">
                    <span class="employee-topbar-greeting">Halo, {{ Auth::user()->name }}</span>
                    <span class="employee-avatar employee-avatar-small">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                </div>
            </header>

            <main class="employee-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <section class="employee-welcome-banner">
                    <div class="employee-welcome-copy">
                        <span class="employee-eyebrow">WORKSPACE OVERVIEW</span>
                        <h1>Halo, {{ Auth::user()->name }}!</h1>
                        <p>Selamat datang di MeetSpace. Kelola kebutuhan ruang rapat kamu di sini.</p>
                    </div>
                    <span class="employee-welcome-mark" aria-hidden="true">
                        <svg><use href="#employee-icon-calendar"></use></svg>
                    </span>
                </section>

                <section class="employee-actions-section" aria-labelledby="employee-actions-heading">
                    <div class="employee-section-heading">
                        <div>
                            <h2 id="employee-actions-heading">Akses cepat</h2>
                            <p>Pilih kebutuhan workspace yang ingin kamu kelola.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.rooms') }}">
                                <span class="employee-action-icon employee-action-icon-blue"><svg><use href="#employee-icon-door"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Ruang Rapat</span>
                                    <span class="employee-action-description">Lihat informasi dan ketersediaan ruang rapat.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.bookings.index') }}">
                                <span class="employee-action-icon employee-action-icon-cyan"><svg><use href="#employee-icon-calendar"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Pemesanan Saya</span>
                                    <span class="employee-action-description">Lihat status pemesanan ruang rapat kamu.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.payments.index') }}">
                                <span class="employee-action-icon employee-action-icon-green"><svg><use href="#employee-icon-card"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Pembayaran</span>
                                    <span class="employee-action-description">Lakukan konfirmasi pembayaran pemesanan.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.announcements.index') }}">
                                <span class="employee-action-icon employee-action-icon-amber"><svg><use href="#employee-icon-megaphone"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Pengumuman</span>
                                    <span class="employee-action-description">Baca informasi dan pengumuman terbaru.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                    </div>
                </section>

                <section class="employee-account-card" aria-labelledby="employee-account-heading">
                    <div class="employee-account-heading">
                        <span class="employee-action-icon employee-action-icon-violet"><svg><use href="#employee-icon-user"></use></svg></span>
                        <div>
                            <h2 id="employee-account-heading">Informasi Akun</h2>
                            <p>Detail akun MeetSpace kamu.</p>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <span class="employee-account-label">Nama Lengkap</span>
                            <p class="employee-account-value">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <span class="employee-account-label">Email</span>
                            <p class="employee-account-value">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </section>

                <footer class="employee-footer">
                    <span>MeetSpace <span aria-hidden="true">&middot;</span> Workspace management</span>
                    <span>Dashboard Karyawan</span>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>Dashboard Admin | MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <svg class="admin-icon-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="icon-grid" viewBox="0 0 24 24">
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"></rect>
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.5"></rect>
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5"></rect>
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.5"></rect>
        </symbol>
        <symbol id="icon-users" viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="10" cy="7" r="4"></circle>
            <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
        </symbol>
        <symbol id="icon-door" viewBox="0 0 24 24">
            <path d="M4 21h16M6 21V4.5a1 1 0 0 1 .8-1l10-2A1 1 0 0 1 18 2.5V21"></path>
            <path d="M14 12h.01"></path>
        </symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
            <path d="M16 3v4M8 3v4M3 11h18"></path>
        </symbol>
        <symbol id="icon-card" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
            <path d="M3 10h18M7 15h3"></path>
        </symbol>
        <symbol id="icon-megaphone" viewBox="0 0 24 24">
            <path d="m3 11 18-5v12L3 13v-2Z"></path>
            <path d="M11.6 15.4 13 21l-4-1-1.6-6.1M21 12h.01"></path>
        </symbol>
        <symbol id="icon-arrow" viewBox="0 0 24 24">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
        </symbol>
        <symbol id="icon-menu" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"></path>
        </symbol>
        <symbol id="icon-logout" viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5M15 12H3"></path>
            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
        </symbol>
        <symbol id="icon-check" viewBox="0 0 24 24">
            <path d="m5 12 4 4L19 6"></path>
        </symbol>
        <symbol id="icon-clock" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 7v5l3 2"></path>
        </symbol>
    </svg>

    <div class="admin-shell d-lg-flex">
        <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header admin-sidebar-mobile-header">
                <a class="admin-brand" href="{{ route('admin.dashboard') }}" id="adminSidebarLabel">
                    <span class="ms-dashboard-brand-mark"><img src="{{ asset('images/LogoMeetSpace.png') }}" alt="MeetSpace"></span>
                    <span class="admin-brand-copy">
                        <span class="admin-brand-caption">WORKSPACE ADMIN</span>
                    </span>
                </a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
            </div>

            <div class="admin-sidebar-content">
                <a class="admin-brand admin-brand-desktop" href="{{ route('admin.dashboard') }}">
                    <span class="ms-dashboard-brand-mark"><img src="{{ asset('images/LogoMeetSpace.png') }}" alt="MeetSpace"></span>
                    <span class="admin-brand-copy">
                        <span class="admin-brand-caption">WORKSPACE ADMIN</span>
                    </span>
                </a>

                <div class="admin-nav-label">WORKSPACE</div>
                <nav class="admin-nav" aria-label="Navigasi utama">
                    <a class="admin-nav-link active" href="{{ route('admin.dashboard') }}" aria-current="page">
                        <svg><use href="#icon-grid"></use></svg><span>Dashboard</span>
                    </a>
                    <a class="admin-nav-link" href="{{ route('admin.rooms.index') }}">
                        <svg><use href="#icon-door"></use></svg><span>Manajemen Ruangan</span>
                    </a>
                    <a class="admin-nav-link" href="{{ route('admin.bookings') }}">
                        <svg><use href="#icon-calendar"></use></svg><span>Manajemen Booking</span>
                    </a>
                </nav>

                <div class="admin-nav-label admin-nav-label-spaced">PENGELOLAAN</div>
                <nav class="admin-nav" aria-label="Pengelolaan">
                    <a class="admin-nav-link" href="{{ route('admin.registrations') }}">
                        <svg><use href="#icon-users"></use></svg><span>Verifikasi Pendaftaran</span>
                        @if ($pendingRegistrations > 0)
                            <span class="admin-nav-badge">{{ $pendingRegistrations }}</span>
                        @endif
                    </a>
                    <a class="admin-nav-link" href="{{ route('admin.payments') }}">
                        <svg><use href="#icon-card"></use></svg><span>Verifikasi Pembayaran</span>
                    </a>
                    <a class="admin-nav-link" href="{{ route('admin.announcements.index') }}">
                        <svg><use href="#icon-megaphone"></use></svg><span>Pengumuman</span>
                    </a>
                </nav>

                <div class="admin-sidebar-footer">
                    <div class="admin-user">
                        <span class="admin-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                        <span class="admin-user-copy">
                            <span class="admin-user-name">{{ Auth::user()->name }}</span>
                            <span class="admin-user-role">Administrator</span>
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

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu navigasi">
                    <svg><use href="#icon-menu"></use></svg>
                </button>
                <div class="admin-breadcrumb">
                    <span>Workspace</span><span class="admin-breadcrumb-divider">/</span><strong>Dashboard</strong>
                </div>
                <div class="admin-topbar-user">
                    <span class="admin-topbar-greeting">Halo, {{ Auth::user()->name }}</span>
                    <span class="admin-avatar admin-avatar-small">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                </div>
            </header>

            <main class="admin-content">
                <section class="admin-welcome-banner">
                    <div class="admin-welcome-copy">
                        <span class="admin-eyebrow">OVERVIEW</span>
                        <h1>Selamat datang, {{ Auth::user()->name }}</h1>
                        <p>Pantau aktivitas dan kelola kebutuhan ruang meeting tim Anda dari satu tempat.</p>
                        <a class="admin-banner-link" href="{{ route('admin.bookings') }}">
                            Lihat pengajuan booking
                            <svg><use href="#icon-arrow"></use></svg>
                        </a>
                    </div>
                    <div class="admin-banner-art" aria-hidden="true">
                        <span class="admin-art-orbit admin-art-orbit-one"></span>
                        <span class="admin-art-orbit admin-art-orbit-two"></span>
                        <span class="admin-art-card admin-art-card-back"></span>
                        <span class="admin-art-card admin-art-card-front">
                            <span class="admin-art-window"></span>
                            <span class="admin-art-line admin-art-line-long"></span>
                            <span class="admin-art-line"></span>
                            <span class="admin-art-dot"></span>
                        </span>
                    </div>
                </section>

                <div class="row g-4 admin-dashboard-grid">
                    <div class="col-lg-8">
                        <section class="admin-actions-section" aria-labelledby="actions-heading">
                            <div class="admin-section-heading">
                                <div>
                                    <h2 id="actions-heading">Akses cepat</h2>
                                    <p>Pilih area yang ingin Anda kelola.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-xl-6">
                                    <a class="admin-action-card" href="{{ route('admin.registrations') }}">
                                        <span class="admin-action-icon admin-action-icon-blue"><svg><use href="#icon-users"></use></svg></span>
                                        <span class="admin-action-copy">
                                            <span class="admin-action-title">Pendaftaran Karyawan</span>
                                            <span class="admin-action-description">Tinjau dan kelola akun yang mendaftar.</span>
                                        </span>
                                        @if ($pendingRegistrations > 0)
                                            <span class="admin-action-count">{{ $pendingRegistrations }}</span>
                                        @endif
                                        <svg class="admin-action-arrow"><use href="#icon-arrow"></use></svg>
                                    </a>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <a class="admin-action-card" href="{{ route('admin.rooms.index') }}">
                                        <span class="admin-action-icon admin-action-icon-violet"><svg><use href="#icon-door"></use></svg></span>
                                        <span class="admin-action-copy">
                                            <span class="admin-action-title">Ruang Meeting</span>
                                            <span class="admin-action-description">Atur informasi dan ketersediaan ruangan.</span>
                                        </span>
                                        <svg class="admin-action-arrow"><use href="#icon-arrow"></use></svg>
                                    </a>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <a class="admin-action-card" href="{{ route('admin.bookings') }}">
                                        <span class="admin-action-icon admin-action-icon-cyan"><svg><use href="#icon-calendar"></use></svg></span>
                                        <span class="admin-action-copy">
                                            <span class="admin-action-title">Booking Ruangan</span>
                                            <span class="admin-action-description">Periksa dan tindak lanjuti pengajuan meeting.</span>
                                        </span>
                                        <svg class="admin-action-arrow"><use href="#icon-arrow"></use></svg>
                                    </a>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <a class="admin-action-card" href="{{ route('admin.payments') }}">
                                        <span class="admin-action-icon admin-action-icon-green"><svg><use href="#icon-card"></use></svg></span>
                                        <span class="admin-action-copy">
                                            <span class="admin-action-title">Verifikasi Pembayaran</span>
                                            <span class="admin-action-description">Periksa bukti pembayaran yang dikirim.</span>
                                        </span>
                                        <svg class="admin-action-arrow"><use href="#icon-arrow"></use></svg>
                                    </a>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <a class="admin-action-card" href="{{ route('admin.announcements.index') }}">
                                        <span class="admin-action-icon admin-action-icon-amber"><svg><use href="#icon-megaphone"></use></svg></span>
                                        <span class="admin-action-copy">
                                            <span class="admin-action-title">Pengumuman</span>
                                            <span class="admin-action-description">Sampaikan informasi kepada seluruh karyawan.</span>
                                        </span>
                                        <svg class="admin-action-arrow"><use href="#icon-arrow"></use></svg>
                                    </a>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-lg-4">
                        <section class="admin-overview-section" aria-labelledby="overview-heading">
                            <div class="admin-section-heading">
                                <div>
                                    <h2 id="overview-heading">Ringkasan</h2>
                                    <p>Ikhtisar akun karyawan di MeetSpace.</p>
                                </div>
                            </div>

                            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-1 g-3">
                                <div class="col">
                                    <article class="admin-stat-card admin-stat-card-compact">
                                        <span class="admin-stat-icon admin-stat-icon-blue"><svg><use href="#icon-users"></use></svg></span>
                                        <div class="admin-stat-copy">
                                            <p class="admin-stat-label">Total Karyawan</p>
                                            <div class="admin-stat-value">{{ $totalEmployees }}</div>
                                            <p class="admin-stat-footnote">Terdaftar di workspace</p>
                                        </div>
                                    </article>
                                </div>
                                <div class="col">
                                    <article class="admin-stat-card admin-stat-card-compact">
                                        <span class="admin-stat-icon admin-stat-icon-amber"><svg><use href="#icon-clock"></use></svg></span>
                                        <div class="admin-stat-copy">
                                            <p class="admin-stat-label">Menunggu Verifikasi</p>
                                            <div class="admin-stat-value">{{ $pendingRegistrations }}</div>
                                            <p class="admin-stat-footnote">Pendaftaran menunggu persetujuan</p>
                                        </div>
                                    </article>
                                </div>
                                <div class="col">
                                    <article class="admin-stat-card admin-stat-card-compact">
                                        <span class="admin-stat-icon admin-stat-icon-green"><svg><use href="#icon-check"></use></svg></span>
                                        <div class="admin-stat-copy">
                                            <p class="admin-stat-label">Pendaftaran Disetujui</p>
                                            <div class="admin-stat-value">{{ $approvedRegistrations }}</div>
                                            <p class="admin-stat-footnote">Karyawan siap menggunakan MeetSpace</p>
                                        </div>
                                    </article>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <footer class="admin-footer">
                    <span>MeetSpace <span aria-hidden="true">&middot;</span> Workspace management</span>
                    <span>Dashboard Admin</span>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>

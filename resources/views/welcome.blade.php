
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>MeetSpace - Ruang Meeting Lebih Mudah</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ms-public-page">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom ms-public-navbar">
        <div class="container-xl">
            <a class="navbar-brand ms-brand text-dark" href="{{ route('home') }}" aria-label="MeetSpace - Beranda">
                <img src="{{ asset('images/LogoMeetSpace.png') }}" class="ms-brand-logo" alt="MeetSpace">
            </a>

            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-primary px-3 px-sm-4">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary px-3 px-sm-4">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <main>
        <section class="ms-public-hero ms-public-hero-poster-section">
            <img
                class="ms-public-hero-poster-image"
                src="{{ asset('images/meeting-room-poster.jpg') }}"
                alt=""
                aria-hidden="true"
            >
            <div class="ms-public-hero-overlay" aria-hidden="true"></div>

            <div class="container-xl">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7 ms-public-hero-content">
                        <span class="ms-public-eyebrow">
                            <span aria-hidden="true">✦</span>
                            WORKSPACE MEETING MANAGEMENT
                        </span>

                        <h1>A Better Space for <span>Better Meetings.</span></h1>

                        <p class="ms-public-hero-copy">
                            MeetSpace helps your team discover meeting rooms, request bookings, and keep every meeting organized in one place.
                        </p>

                        <div class="ms-public-hero-actions">
                            <a href="{{ route('login') }}" class="btn btn-light">
                                Explore Meeting Rooms
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light">
                                Get Started
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ms-public-preview ms-public-preview-glass">
                            <div class="ms-public-preview-head">
                                <span class="ms-public-preview-title">Ruang meeting, lebih teratur</span>
                                <span class="ms-public-preview-badge">MeetSpace</span>
                            </div>
                            <div class="ms-public-room-card">
                                <span class="ms-public-room-icon" aria-hidden="true">⌂</span>
                                <span class="ms-public-room-copy">
                                    <strong>Pilih ruang sesuai kebutuhan</strong>
                                    <small>Lihat fasilitas dan kapasitas ruangan.</small>
                                </span>
                                <span class="ms-public-room-time">01</span>
                            </div>
                            <div class="ms-public-room-card">
                                <span class="ms-public-room-icon" aria-hidden="true">◷</span>
                                <span class="ms-public-room-copy">
                                    <strong>Ajukan jadwal dengan mudah</strong>
                                    <small>Permintaan diteruskan untuk persetujuan.</small>
                                </span>
                                <span class="ms-public-room-time">02</span>
                            </div>
                            <div class="ms-public-room-card">
                                <span class="ms-public-room-icon" aria-hidden="true">✓</span>
                                <span class="ms-public-room-copy">
                                    <strong>Pantau status pemesanan</strong>
                                    <small>Periksa pembaruan booking dan pembayaran.</small>
                                </span>
                                <span class="ms-public-room-time">03</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="ms-feature-section">
            <div class="container-xl">
                <div class="row align-items-end mb-4">
                    <div class="col-lg-8">
                        <span class="ms-section-eyebrow">DIBUAT UNTUK KERJA TIM</span>
                        <h2 class="ms-section-title">Semua kebutuhan ruang rapat dalam satu tempat.</h2>
                        <p class="ms-section-description mb-0">Alur yang jelas membantu tim fokus pada hal terpenting: pertemuannya.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <article class="ms-feature-card">
                            <span class="ms-feature-card-mark" aria-hidden="true">⌂</span>
                            <h3>Temukan ruang yang sesuai</h3>
                            <p>Jelajahi daftar ruang meeting beserta kapasitas, lokasi, fasilitas, dan status ketersediaannya.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="ms-feature-card">
                            <span class="ms-feature-card-mark" aria-hidden="true">◷</span>
                            <h3>Kelola pemesanan</h3>
                            <p>Ajukan jadwal meeting dan lihat perkembangan persetujuannya melalui riwayat pemesanan.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="ms-feature-card">
                            <span class="ms-feature-card-mark" aria-hidden="true">✓</span>
                            <h3>Ikuti proses pembayaran</h3>
                            <p>Unggah bukti pembayaran dan pantau status verifikasi dari halaman akun Anda.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="ms-public-footer">
        <div class="container-xl d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} MeetSpace</span>
            <span>Ruang kerja untuk kolaborasi yang lebih baik.</span>
        </div>
    </footer>
</body>
</html>

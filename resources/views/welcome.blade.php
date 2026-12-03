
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
    <nav class="navbar navbar-expand-lg navbar-light bg-white ms-public-navbar sticky-top" data-public-navbar>
        <div class="container-xl">
            <a class="navbar-brand ms-brand text-dark" href="{{ route('home') }}" aria-label="MeetSpace - Beranda">
                <x-meetspace-logo />
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#msPublicNavbar"
                aria-controls="msPublicNavbar"
                aria-expanded="false"
                aria-label="Buka atau tutup navigasi"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="msPublicNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 ms-public-nav">
                    <li class="nav-item">
                        <a class="nav-link ms-public-nav-link active" href="#beranda" aria-current="location" data-public-nav-link>Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ms-public-nav-link" href="#tentang-kami" data-public-nav-link>Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ms-public-nav-link" href="#pilihan-ruangan" data-public-nav-link>Ruangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ms-public-nav-link" href="#pengumuman-terbaru" data-public-nav-link>Pengumuman</a>
                    </li>
                </ul>

                <div class="ms-public-nav-actions">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary ms-register-btn">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @php
            $userRole = auth()->user()?->role;
            $roomListRoute = match ($userRole) {
                'admin' => 'admin.rooms.index',
                'karyawan' => 'employee.rooms',
                default => 'login',
            };
            $announcementListRoute = match ($userRole) {
                'admin' => 'admin.announcements.index',
                'karyawan' => 'employee.announcements.index',
                default => 'login',
            };
        @endphp

        <section id="beranda" class="ms-public-hero ms-public-hero-poster-section">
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
                            PENGELOLAAN RUANG MEETING
                        </span>

                        <h1>Kelola Ruang Meeting dengan <span>Lebih Mudah.</span></h1>

                        <p class="ms-public-hero-copy">
                            MeetSpace membantu Anda menemukan ruang meeting, mengajukan pemesanan, dan mengatur kebutuhan pertemuan dalam satu platform.
                        </p>

                        <div class="ms-public-hero-actions">
                            <a href="#pilihan-ruangan" class="btn btn-light">
                                Lihat Ruangan
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light">
                                Mulai Sekarang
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
                                    <small>Periksa pembaruan pemesanan dan pembayaran.</small>
                                </span>
                                <span class="ms-public-room-time">03</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang-kami" class="ms-feature-section">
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
                            <p>Ajukan jadwal pertemuan dan lihat perkembangan persetujuannya melalui riwayat pemesanan.</p>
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

        <section class="ms-public-video-section">
            <div class="container-xl">
                <div class="row align-items-end mb-4">
                    <div class="col-lg-8">
                        <span class="ms-section-eyebrow">JELAJAHI MEETSPACE</span>
                        <h2 class="ms-section-title">Ruang untuk kolaborasi yang lebih baik.</h2>
                        <p class="ms-section-description mb-0">
                            Lihat suasana ruang meeting yang tersedia untuk mendukung pertemuan tim Anda.
                        </p>
                    </div>
                </div>

                <div class="ms-public-video-frame">
                    <video
                        class="ms-public-video"
                        controls
                        playsinline
                        preload="metadata"
                        poster="{{ asset('images/meeting-room-poster.jpg') }}"
                        aria-label="Video suasana ruang meeting MeetSpace"
                    >
                        <source src="{{ asset('videos/meeting_room2.mp4') }}" type="video/mp4">
                        Browser Anda tidak mendukung pemutaran video.
                    </video>
                </div>
            </div>
        </section>

        <section id="pilihan-ruangan" class="ms-public-preview-section">
            <div class="container-xl">
                <div class="row align-items-end mb-4">
                    <div class="col-lg-8">
                        <span class="ms-section-eyebrow">RUANG UNTUK SETIAP KEBUTUHAN</span>
                        <h2 class="ms-section-title">Pilihan Ruangan Meeting</h2>
                        <p class="ms-section-description mb-0">
                            Lihat lokasi, kapasitas, dan ketersediaan ruang sebelum Anda memulai.
                        </p>
                    </div>
                </div>

                @forelse ($rooms as $room)
                    @if ($loop->first)
                        <div class="row g-4">
                    @endif
                    <div class="col-md-6 col-xl-4">
                        <article class="ms-public-preview-card">
                            <div class="ms-public-preview-card-media">
                                @if ($room->image)
                                    <img
                                        src="{{ asset('storage/' . $room->image) }}"
                                        alt="Foto {{ $room->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="ms-public-preview-placeholder">
                                        <span aria-hidden="true">⌂</span>
                                        <small>Foto belum tersedia</small>
                                    </div>
                                @endif
                            </div>

                            <div class="ms-public-preview-card-body">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <h3 class="ms-public-preview-card-title">{{ $room->name }}</h3>
                                    @if ($room->status === 'available')
                                        <span class="badge rounded-pill bg-success">Tersedia</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary">Tidak Tersedia</span>
                                    @endif
                                </div>

                                <p class="ms-public-preview-card-meta">
                                    {{ $room->location }} <span aria-hidden="true">·</span> Kapasitas {{ $room->capacity }} orang
                                </p>
                                <p class="ms-public-preview-card-description mb-0">
                                    {{ \Illuminate\Support\Str::limit($room->description, 150) }}
                                </p>
                            </div>
                        </article>
                    </div>
                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="ms-public-empty-state">
                        <span class="ms-public-empty-state-mark" aria-hidden="true">⌂</span>
                        <h3>Belum ada pilihan ruangan</h3>
                        <p class="mb-0">Informasi ruangan akan ditampilkan di sini.</p>
                    </div>
                @endforelse

                <div class="text-center mt-4">
                    <a href="{{ route($roomListRoute) }}" class="btn btn-outline-primary px-4">
                        Lihat Semua Ruangan
                    </a>
                </div>
            </div>
        </section>

        <section id="pengumuman-terbaru" class="ms-public-preview-section ms-public-announcement-section">
            <div class="container-xl">
                <div class="row align-items-end mb-4">
                    <div class="col-lg-8">
                        <span class="ms-section-eyebrow">INFORMASI TERKINI</span>
                        <h2 class="ms-section-title">Pengumuman Terbaru</h2>
                        <p class="ms-section-description mb-0">
                            Ikuti informasi dan pembaruan dari MeetSpace.
                        </p>
                    </div>
                </div>

                @forelse ($announcements as $announcement)
                    @if ($loop->first)
                        <div class="row g-4">
                    @endif
                    <div class="col-md-6 col-xl-4">
                        <article class="ms-public-preview-card">
                            <div class="ms-public-preview-card-media">
                                @if ($announcement->image)
                                    <img
                                        src="{{ asset('storage/' . $announcement->image) }}"
                                        alt="Gambar pengumuman: {{ $announcement->title }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="ms-public-preview-placeholder ms-public-announcement-placeholder">
                                        <span aria-hidden="true">✦</span>
                                        <small>Informasi MeetSpace</small>
                                    </div>
                                @endif
                            </div>

                            <div class="ms-public-preview-card-body">
                                <h3 class="ms-public-preview-card-title">{{ $announcement->title }}</h3>
                                <p class="ms-public-preview-card-description mb-3">
                                    {{ \Illuminate\Support\Str::limit($announcement->content, 180) }}
                                </p>
                                <small class="ms-public-preview-card-date mt-auto">
                                    Dipublikasikan {{ $announcement->created_at->locale('id')->translatedFormat('d M Y') }}
                                </small>
                            </div>
                        </article>
                    </div>
                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="ms-public-empty-state">
                        <span class="ms-public-empty-state-mark" aria-hidden="true">✦</span>
                        <h3>Belum ada pengumuman terbaru</h3>
                        <p class="mb-0">Silakan kembali lagi nanti untuk melihat informasi terbaru.</p>
                    </div>
                @endforelse

                @if ($hasMoreAnnouncements)
                    <div class="text-center mt-4">
                        <a href="{{ route($announcementListRoute) }}" class="btn btn-outline-primary px-4">
                            Lihat Semua Pengumuman
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="ms-public-cta-section">
            <div class="container-xl">
                <div class="ms-public-cta-card">
                    <div>
                        <span class="ms-section-eyebrow">MULAI BERSAMA MEETSPACE</span>
                        <h2>Siap merencanakan pertemuan berikutnya?</h2>
                        <p class="mb-0">Masuk atau daftarkan akun untuk mengajukan pemesanan ruang meeting.</p>
                    </div>
                    <div class="ms-public-cta-actions">
                        <a href="{{ route('login') }}" class="btn btn-light px-4">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4">Daftar</a>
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

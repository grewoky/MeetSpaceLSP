<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>Dasbor Admin | MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>
        <main class="admin-content">
                <section class="admin-welcome-banner">
                    <div class="admin-welcome-copy">
                        <span class="admin-eyebrow">RINGKASAN</span>
                        <h1>Selamat datang, {{ Auth::user()->name }}</h1>
                        <p>Pantau aktivitas dan kelola kebutuhan ruang meeting tim Anda dari satu tempat.</p>
                        <a class="admin-banner-link" href="{{ route('admin.bookings') }}">
                            Lihat pengajuan pemesanan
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
                                            <span class="admin-action-title">Pemesanan Ruangan</span>
                                            <span class="admin-action-description">Periksa dan tindak lanjuti pengajuan pemesanan.</span>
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
                                            <p class="admin-stat-footnote">Terdaftar di ruang kerja</p>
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

                <section class="admin-actions-section" aria-labelledby="admin-bookings-heading">
                    <div class="admin-section-heading">
                        <div>
                            <h2 id="admin-bookings-heading">Daftar Booking</h2>
                            <p>Nominal booking ditampilkan sesuai durasi dan nilai yang tersimpan.</p>
                        </div>
                        <a href="{{ route('admin.bookings') }}" class="btn btn-outline-primary btn-sm">
                            Lihat semua
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.dashboard') }}" class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="row g-2 align-items-end">
                                <div class="col-lg-4">
                                    <label for="dashboard-booking-search" class="form-label">Cari booking</label>
                                    <input
                                        id="dashboard-booking-search"
                                        type="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        class="form-control"
                                        placeholder="Nama karyawan atau ruangan"
                                    >
                                    @error('search')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-status" class="form-label">Status</label>
                                    <select id="dashboard-booking-status" name="status" class="form-select">
                                        <option value="">Semua status</option>
                                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-date-from" class="form-label">Dari tanggal</label>
                                    <input id="dashboard-booking-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                                    @error('date_from')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-date-to" class="form-label">Sampai tanggal</label>
                                    <input id="dashboard-booking-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                                    @error('date_to')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-sort" class="form-label">Urutkan</label>
                                    <select id="dashboard-booking-sort" name="sort" class="form-select">
                                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Terbaru</option>
                                        <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                                    </select>
                                    @error('sort')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-primary">Terapkan</button>
                                @if (request()->hasAny(['search', 'status', 'date_from', 'date_to', 'sort']))
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>

                    @if ($latestBookings->isEmpty())
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-secondary">
                                {{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Tidak ada booking yang sesuai dengan pencarian atau filter.' : 'Belum ada booking.' }}
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Karyawan</th>
                                            <th>Ruangan</th>
                                            <th>Tanggal</th>
                                            <th>Jam</th>
                                            <th>Total Pembayaran</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($latestBookings as $booking)
                                            <tr>
                                                <td>{{ $booking->user->name ?? 'Pengguna tidak tersedia' }}</td>
                                                <td>{{ $booking->room->name ?? 'Ruangan tidak tersedia' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                                </td>
                                                <td>Rp{{ number_format((float) $booking->amountForDisplay(), 0, ',', '.') }}</td>
                                                <td>
                                                    @if ($booking->status === 'pending')
                                                        Menunggu Persetujuan
                                                    @elseif ($booking->status === 'approved')
                                                        Disetujui
                                                    @elseif ($booking->status === 'rejected')
                                                        Ditolak
                                                    @else
                                                        Status tidak diketahui
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <x-list-pagination :items="$latestBookings" label="booking" />
                </section>

                <footer class="admin-footer">
                    <span>MeetSpace <span aria-hidden="true">&middot;</span> Pengelolaan ruang kerja</span>
                    <span>Dasbor Admin</span>
                </footer>
        </main>
    </x-admin-layout>
</body>
</html>

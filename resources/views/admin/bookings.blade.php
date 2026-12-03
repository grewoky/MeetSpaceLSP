<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pemesanan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h2 class="ms-page-title">Manajemen Pemesanan</h2>
                <p class="ms-page-description">
                Kelola pengajuan pemesanan ruang rapat dari karyawan.
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.bookings') }}" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-4">
                            <label for="booking-search" class="form-label">Cari booking</label>
                            <input
                                id="booking-search"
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
                            <label for="booking-status" class="form-label">Status</label>
                            <select id="booking-status" name="status" class="form-select">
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
                            <label for="booking-date-from" class="form-label">Dari tanggal</label>
                            <input id="booking-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                            @error('date_from')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-lg-2">
                            <label for="booking-date-to" class="form-label">Sampai tanggal</label>
                            <input id="booking-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                            @error('date_to')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-lg-2">
                            <label for="booking-sort" class="form-label">Urutkan</label>
                            <select id="booking-sort" name="sort" class="form-select">
                                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Tanggal terbaru</option>
                                <option value="oldest" @selected(request('sort') === 'oldest')>Tanggal terlama</option>
                            </select>
                            @error('sort')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Terapkan</button>
                        @if (request()->hasAny(['search', 'status', 'date_from', 'date_to', 'sort']))
                            <a href="{{ route('admin.bookings') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                @if ($bookings->isEmpty())
                    <div class="ms-empty-state">
                        <div class="ms-empty-state-mark" aria-hidden="true">◷</div>
                        <h5>{{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Tidak Ada Hasil Pencarian' : 'Belum Ada Pengajuan Pemesanan' }}</h5>
                        <p class="text-secondary">
                            {{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Coba ubah pencarian atau filter Anda.' : 'Pengajuan pemesanan dari karyawan akan muncul di sini.' }}
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nomor</th>
                                    <th>Karyawan</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Total Pembayaran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td>{{ $bookings->firstItem() + $loop->index }}</td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $booking->user->name ?? 'Pengguna tidak tersedia' }}
                                            </div>
                                            <small class="text-secondary">
                                                {{ $booking->user->email ?? '-' }}
                                            </small>
                                        </td>

                                        <td class="fw-semibold">
                                            {{ $booking->room->name ?? 'Ruangan tidak tersedia' }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                        </td>

                                        <td class="fw-semibold">
                                            Rp{{ number_format((float) $booking->amountForDisplay(), 0, ',', '.') }}
                                        </td>

                                        <td>
                                            @if ($booking->status === 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                            @elseif ($booking->status === 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($booking->status === 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Status tidak diketahui
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($booking->status === 'pending')
                                                <div class="d-flex gap-2">
                                                    <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Setujui pemesanan ini?')">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Tolak pemesanan ini?')">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-secondary small">Sudah diproses</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <x-list-pagination :items="$bookings" label="pemesanan" />
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                Kembali ke Dasbor
            </a>
        </div>

    </main>
    </x-admin-layout>

</body>
</html>

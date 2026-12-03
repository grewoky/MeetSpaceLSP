<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h3 class="ms-page-title">Riwayat Pembayaran</h3>
                <p class="ms-page-description">Lihat informasi dan status pembayaran pemesanan ruang rapat kamu.</p>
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

        <form method="GET" action="{{ route('employee.payments.index') }}" class="mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label for="payment-search" class="form-label">Cari riwayat pembayaran</label>
                    <input
                        id="payment-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Nama ruangan atau tanggal booking"
                    >
                    @error('search')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="payment-status" class="form-label">Status pembayaran</label>
                    <select id="payment-status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="unpaid" @selected(request('status') === 'unpaid')>Belum dibayar</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                    </select>
                    @error('status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="payment-date-from" class="form-label">Booking dari</label>
                    <input id="payment-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                    @error('date_from')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="payment-date-to" class="form-label">Booking sampai</label>
                    <input id="payment-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                    @error('date_to')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="payment-sort" class="form-label">Urutkan</label>
                    <select id="payment-sort" name="sort" class="form-select">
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
                    <a href="{{ route('employee.payments.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @forelse ($bookings as $booking)

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">
                                {{ $booking->room->name }}
                            </h5>

                            <small class="text-secondary">
                                Tanggal:
                                {{ \Carbon\Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('d M Y') }}
                            </small>
                        </div>

                        @if ($booking->payment)
                            @if ($booking->payment->status === 'approved')
                                <span class="badge bg-success">Pembayaran Disetujui</span>
                            @elseif ($booking->payment->status === 'pending')
                                <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                            @else
                                <span class="badge bg-danger">Pembayaran Ditolak</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">Belum Dibayar</span>
                        @endif
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-secondary">Waktu Pemesanan</small>
                            <p class="fw-semibold mb-0">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-secondary">Total Pembayaran</small>
                            <p class="fw-semibold mb-0">
                                Rp{{ number_format((float) $booking->amountForDisplay(), 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        @if ($booking->status === 'approved')
                            @if (!$booking->payment || $booking->payment->status === 'rejected')
                                <a href="{{ route('employee.payments.create', $booking->id) }}"
                                   class="btn btn-primary btn-sm">
                                    {{ $booking->payment ? 'Kirim Ulang Pembayaran' : 'Lakukan Pembayaran' }}
                                </a>
                            @elseif ($booking->payment->status === 'pending')
                                <span class="text-warning small fw-semibold">
                                    Menunggu verifikasi Admin
                                </span>
                            @else
                                <span class="text-success small fw-semibold">
                                    Pembayaran selesai
                                </span>
                            @endif
                        @else
                            <span class="text-secondary small">
                                Pembayaran tersedia setelah pemesanan disetujui.
                            </span>
                        @endif
                    </div>

                </div>
            </div>

        @empty

            <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body ms-empty-state">
                <h5>{{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Tidak Ada Hasil Pencarian' : 'Belum Ada Riwayat Pembayaran' }}</h5>
                <p class="mb-3">
                        {{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Coba ubah pencarian atau filter Anda.' : 'Kamu belum memiliki pemesanan ruang rapat.' }}
                    </p>

                    @unless (request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                        <a href="{{ route('employee.rooms') }}" class="btn btn-primary">
                            Lihat Ruangan
                        </a>
                    @endunless
                </div>
            </div>

        @endforelse

        <x-list-pagination :items="$bookings" label="pemesanan" />
    </main>
    </x-employee-layout>
</body>
</html>

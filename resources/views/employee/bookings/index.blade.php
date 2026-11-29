<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light ms-app-page">
    @include('partials.employee-topbar')

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h2 class="ms-page-title">Riwayat Pemesanan Saya</h2>
                <p class="ms-page-description">Pantau semua pengajuan booking ruang rapat dan status pembayaran kamu.</p>
            </div>
            <a href="{{ route('employee.bookings.create') }}" class="btn btn-primary">Booking Ruangan</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                @if ($bookings->isEmpty())
                    <div class="ms-empty-state">
                        <div class="ms-empty-state-mark" aria-hidden="true">◷</div>
                        <h5>Belum Ada Pemesanan</h5>
                        <p class="text-secondary">
                            Kamu belum pernah mengajukan booking ruangan.
                        </p>

                        <a href="{{ route('employee.rooms') }}" class="btn btn-primary">
                            Lihat Ruangan
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Durasi</th>
                                    <th>Status Booking</th>
                                    <th>Pembayaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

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

                                        <td>
                                            {{ \Carbon\Carbon::parse($booking->start_time)->diffInMinutes(\Carbon\Carbon::parse($booking->end_time)) / 60 }}
                                            Jam
                                        </td>

                                        <!-- Status Booking -->
                                        <td>
                                            @if ($booking->status === 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif ($booking->status === 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($booking->status === 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Status Pembayaran -->
                                        <td>
                                            @if ($booking->payment)
                                                @if ($booking->payment->status === 'pending')
                                                    <span class="badge bg-warning text-dark">
                                                        Menunggu Verifikasi
                                                    </span>
                                                @elseif ($booking->payment->status === 'approved')
                                                    <span class="badge bg-success">Lunas</span>
                                                @elseif ($booking->payment->status === 'rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($booking->payment->status) }}
                                                    </span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">Belum Bayar</span>
                                            @endif
                                        </td>

                                        <!-- Aksi Pembayaran -->
                                        <td>
                                            @if ($booking->status === 'approved')
                                                @if (!$booking->payment || $booking->payment->status === 'rejected')
                                                    <a href="{{ route('employee.payments.create', $booking->id) }}"
                                                       class="btn btn-primary btn-sm">
                                                        Bayar Sekarang
                                                    </a>
                                                @elseif ($booking->payment->status === 'pending')
                                                    <span class="text-warning small fw-semibold">
                                                        Menunggu Verifikasi
                                                    </span>
                                                @elseif ($booking->payment->status === 'approved')
                                                    <span class="text-success small fw-semibold">
                                                        Pembayaran Selesai
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-secondary small">-</span>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>

    </main>

</body>
</html>

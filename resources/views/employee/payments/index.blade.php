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
                <h5>Belum Ada Riwayat Pembayaran</h5>
                <p class="mb-3">
                        Kamu belum memiliki pemesanan ruang rapat.
                    </p>

                    <a href="{{ route('employee.rooms') }}" class="btn btn-primary">
                        Lihat Ruangan
                    </a>
                </div>
            </div>

        @endforelse

    </main>
    </x-employee-layout>
</body>
</html>

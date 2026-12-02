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

                @if ($bookings->isEmpty())
                    <div class="ms-empty-state">
                        <div class="ms-empty-state-mark" aria-hidden="true">◷</div>
                        <h5>Belum Ada Pengajuan Pemesanan</h5>
                        <p class="text-secondary">
                            Pengajuan pemesanan dari karyawan akan muncul di sini.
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
                                        <td>{{ $loop->iteration }}</td>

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

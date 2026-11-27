<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                MeetSpace Admin
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white">{{ Auth::user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">Manajemen Booking</h2>
            <p class="text-secondary">
                Kelola pengajuan pemesanan ruang rapat dari karyawan.
            </p>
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
                    <div class="text-center py-5">
                        <div class="fs-1 mb-3">📅</div>
                        <h5 class="fw-bold">Belum Ada Pengajuan Booking</h5>
                        <p class="text-secondary">
                            Pengajuan booking dari karyawan akan muncul di sini.
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Karyawan</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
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

                                        <td>
                                            @if ($booking->status === 'pending')
                                                <div class="d-flex gap-2">
                                                    <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Setujui booking ini?')">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Tolak booking ini?')">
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
                Kembali ke Dashboard
            </a>
        </div>

    </main>

</body>
</html>

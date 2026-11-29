<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h2 class="ms-page-title">Verifikasi Pembayaran</h2>
                <p class="ms-page-description">
                Periksa bukti pembayaran karyawan dan tentukan status pembayarannya.
                </p>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Nomor</th>
                                <th>Karyawan</th>
                                <th>Ruangan</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Jumlah</th>
                                <th>Bukti Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $payment->booking->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $payment->booking->room->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($payment->booking->booking_date)->format('d-m-Y') }}
                                    </td>

                                    <td class="fw-semibold">
                                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if($payment->payment_proof)
                                            <a href="{{ route('admin.payments.proof', $payment) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-muted">Belum tersedia</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($payment->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                        @elseif($payment->status === 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($payment->status === 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Status tidak diketahui
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($payment->status === 'pending')
                                            <div class="d-flex gap-2">

                                                <form action="{{ route('admin.payments.approve', $payment->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.payments.reject', $payment->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Tolak
                                                    </button>
                                                </form>

                                            </div>
                                        @else
                                            <span class="text-muted small">Sudah diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Belum ada pembayaran yang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </main>
    </x-admin-layout>

</body>
</html>

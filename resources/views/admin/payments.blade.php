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
                <form method="GET" action="{{ route('admin.payments') }}" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-4">
                            <label for="payment-search" class="form-label">Cari pembayaran</label>
                            <input
                                id="payment-search"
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
                            <label for="payment-status" class="form-label">Status pembayaran</label>
                            <select id="payment-status" name="status" class="form-select">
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
                            <label for="payment-date-from" class="form-label">Dari tanggal</label>
                            <input id="payment-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                            @error('date_from')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-lg-2">
                            <label for="payment-date-to" class="form-label">Sampai tanggal</label>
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
                            <a href="{{ route('admin.payments') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>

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
                                    <td>{{ $payments->firstItem() + $loop->index }}</td>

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
                                        {{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Tidak ditemukan pembayaran yang sesuai.' : 'Belum ada pembayaran yang masuk.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-list-pagination :items="$payments" label="pembayaran" />
            </div>
        </div>

    </main>
    </x-admin-layout>

</body>
</html>

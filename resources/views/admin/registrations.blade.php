<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pendaftaran - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>

    <main class="container py-5 ms-page-content">

        <div class="mb-4">

            <h3 class="ms-page-title mt-3">Verifikasi Pendaftaran</h3>
            <p class="ms-page-description">
                Kelola akun karyawan yang telah mendaftar di MeetSpace.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.registrations') }}" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label for="registration-search" class="form-label">Cari karyawan</label>
                            <input
                                id="registration-search"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Nama atau email"
                            >
                            @error('search')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label for="registration-status" class="form-label">Status pendaftaran</label>
                            <select id="registration-status" name="status" class="form-select">
                                <option value="">Semua status</option>
                                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                            </select>
                            @error('status')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label for="registration-sort" class="form-label">Urutkan</label>
                            <select id="registration-sort" name="sort" class="form-select">
                                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Tanggal terbaru</option>
                                <option value="oldest" @selected(request('sort') === 'oldest')>Tanggal terlama</option>
                                <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
                                <option value="name_desc" @selected(request('sort') === 'name_desc')>Nama Z-A</option>
                            </select>
                            @error('sort')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Terapkan</button>
                        @if (request()->hasAny(['search', 'status', 'sort']))
                            <a href="{{ route('admin.registrations') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nomor</th>
                                <th>Nama Karyawan</th>
                                <th>Email</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($registrations as $registration)
                                <tr>
                                    <td>{{ $registrations->firstItem() + $loop->index }}</td>

                                    <td class="fw-semibold">
                                        {{ $registration->name }}
                                    </td>

                                    <td>{{ $registration->email }}</td>

                                    <td>
                                        {{ $registration->created_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        @if ($registration->registration_status === 'pending')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Persetujuan
                                            </span>
                                        @elseif ($registration->registration_status === 'approved')
                                            <span class="badge bg-success">
                                                Disetujui
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($registration->registration_status === 'pending')
                                            <div class="d-flex justify-content-center gap-2">

                                                <form action="{{ route('admin.registrations.approve', $registration->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Apakah kamu yakin ingin menyetujui pendaftaran ini?')">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.registrations.reject', $registration->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Apakah kamu yakin ingin menolak pendaftaran ini?')">
                                                        Tolak
                                                    </button>
                                                </form>

                                            </div>
                                        @else
                                            <span class="text-secondary small">
                                                Sudah diverifikasi
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        {{ request()->hasAny(['search', 'status']) ? 'Tidak ditemukan pendaftaran yang sesuai.' : 'Belum ada pendaftaran karyawan.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-list-pagination :items="$registrations" label="pendaftaran" />
            </div>
        </div>

    </main>
    </x-admin-layout>

</body>
</html>

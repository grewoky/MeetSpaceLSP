
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Ruangan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h2 class="ms-page-title">Manajemen Ruangan</h2>
                <p class="ms-page-description">
                    Kelola data ruang meeting MeetSpace.
                </p>
            </div>

            <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                Tambah Ruangan
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.rooms.index') }}" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label for="room-search" class="form-label">Cari ruangan</label>
                            <input
                                id="room-search"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Nama ruangan atau lokasi"
                            >
                            @error('search')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label for="room-status" class="form-label">Status ruangan</label>
                            <select id="room-status" name="status" class="form-select">
                                <option value="">Semua status</option>
                                <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                                <option value="maintenance" @selected(request('status') === 'maintenance')>Dalam perbaikan</option>
                            </select>
                            @error('status')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label for="room-sort" class="form-label">Urutkan</label>
                            <select id="room-sort" name="sort" class="form-select">
                                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Tanggal terbaru</option>
                                <option value="oldest" @selected(request('sort') === 'oldest')>Tanggal terlama</option>
                                <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
                                <option value="name_desc" @selected(request('sort') === 'name_desc')>Nama Z-A</option>
                                <option value="capacity_asc" @selected(request('sort') === 'capacity_asc')>Kapasitas terkecil</option>
                                <option value="capacity_desc" @selected(request('sort') === 'capacity_desc')>Kapasitas terbesar</option>
                            </select>
                            @error('sort')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Terapkan</button>
                        @if (request()->hasAny(['search', 'status', 'sort']))
                            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nomor</th>
                                <th>Nama Ruangan</th>
                                <th>Kapasitas</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($rooms as $room)
                                <tr>
                                    <td>{{ $rooms->firstItem() + $loop->index }}</td>
                                    <td class="fw-semibold">{{ $room->name }}</td>
                                    <td>{{ $room->capacity }} orang</td>
                                    <td>{{ $room->location }}</td>
                                    <td>
                                        @if ($room->status === 'available')
                                            <span class="badge bg-success">Tersedia</span>
                                        @else
                                            <span class="badge bg-secondary">Dalam Perbaikan</span>
                                        @endif
                                    </td>
                                    
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.rooms.edit', $room->id) }}"
                                            class="btn btn-warning btn-sm">
                                                Ubah
                                            </a>

                                            <form action="{{ route('admin.rooms.destroy', $room->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus ruangan ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        {{ request()->hasAny(['search', 'status']) ? 'Tidak ditemukan ruangan yang sesuai.' : 'Belum ada data ruangan.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <x-list-pagination :items="$rooms" label="ruangan" />
            </div>
        </div>
    </main>
    </x-admin-layout>

</body>
</html>

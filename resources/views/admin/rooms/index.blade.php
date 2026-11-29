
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
                                    <td>{{ $loop->iteration }}</td>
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
                                        Belum ada data ruangan.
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

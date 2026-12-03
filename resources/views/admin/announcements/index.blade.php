<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h3 class="ms-page-title">Kelola Pengumuman</h3>
                <p class="ms-page-description">Tambahkan dan kelola informasi untuk seluruh karyawan.</p>
            </div>

            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                Tambah Pengumuman
            </a>
        </div>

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

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.announcements.index') }}" class="row g-2 align-items-end mb-3">
                    <div class="col-lg-4">
                        <label for="announcement-search" class="form-label">Cari pengumuman</label>
                        <input
                            id="announcement-search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Judul atau isi"
                        >
                        @error('search')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="announcement-date-from" class="form-label">Dari tanggal</label>
                        <input id="announcement-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                        @error('date_from')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="announcement-date-to" class="form-label">Sampai tanggal</label>
                        <input id="announcement-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                        @error('date_to')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="announcement-sort" class="form-label">Urutan</label>
                        <select id="announcement-sort" name="sort" class="form-select">
                            <option value="recent" @selected(request('sort', 'recent') === 'recent')>Terbaru</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                        </select>
                        @error('sort')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Terapkan</button>
                        @if (request()->hasAny(['search', 'date_from', 'date_to', 'sort']))
                            <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-primary">
                            <tr>
                                <th>Nomor</th>
                                <th>Judul</th>
                                <th>Isi Pengumuman</th>
                                <th>Gambar</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($announcements as $announcement)
                                <tr>
                                    <td>{{ $announcements->firstItem() + $loop->index }}</td>

                                    <td class="fw-semibold">
                                        {{ $announcement->title }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::limit($announcement->content, 80) }}
                                    </td>

                                    <td>
                                        @if($announcement->image)
                                            <img src="{{ asset('storage/' . $announcement->image) }}"
                                                 alt="Gambar Pengumuman"
                                                 width="80"
                                                 height="60"
                                                 class="rounded ms-announcement-thumbnail">
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $announcement->created_at->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="{{ route('admin.announcements.edit', $announcement->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Ubah
                                            </a>

                                            <form action="{{ route('admin.announcements.destroy', $announcement->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        {{ request()->hasAny(['search', 'date_from', 'date_to']) ? 'Tidak ditemukan pengumuman yang sesuai filter.' : 'Belum ada pengumuman.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <x-list-pagination :items="$announcements" label="pengumuman" />
            </div>
        </div>

    </main>
    </x-admin-layout>

</body>
</html>

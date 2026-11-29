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
                                    <td>{{ $loop->iteration }}</td>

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
                                        Belum ada pengumuman.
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

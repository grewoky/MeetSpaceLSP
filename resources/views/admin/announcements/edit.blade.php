<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Pengumuman - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
<x-admin-layout>

<main class="container py-5 ms-page-content">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 ms-form-card">
                <div class="card-header bg-primary text-white py-3">
                    <h2 class="h5 mb-0">Ubah Pengumuman</h2>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('admin.announcements.update', $announcement->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Judul Pengumuman</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $announcement->title) }}"
                                required
                            >

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Isi Pengumuman</label>
                            <textarea
                                name="content"
                                rows="5"
                                class="form-control @error('content') is-invalid @enderror"
                                required
                            >{{ old('content', $announcement->content) }}</textarea>

                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label>

                            @if ($announcement->image)
                                <div class="mb-3">
                                    <img
                                        src="{{ asset('storage/' . $announcement->image) }}"
                                        alt="Gambar Pengumuman"
                                        class="img-thumbnail ms-image-preview"
                                    >
                                </div>
                            @else
                                <p class="text-muted">Belum ada gambar.</p>
                            @endif

                            <label class="form-label">Ganti Gambar (Opsional)</label>
                            <input
                                type="file"
                                name="image"
                                class="form-control @error('image') is-invalid @enderror"
                                accept="image/*"
                            >

                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti gambar.
                            </small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.announcements.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</main>
</x-admin-layout>

</body>
</html>
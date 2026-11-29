<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengumuman - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/app.js'])
</head>
<body class="admin-dashboard">
    <x-admin-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h3 class="ms-page-title">Tambah Pengumuman</h3>
                <p class="ms-page-description">Buat informasi atau pengumuman baru untuk karyawan.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 ms-form-card">
            <div class="card-body p-4">

                <form action="{{ route('admin.announcements.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Judul Pengumuman
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Masukkan judul pengumuman"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Isi Pengumuman
                        </label>

                        <textarea name="content"
                                  rows="6"
                                  class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Tuliskan isi pengumuman..."
                                  required>{{ old('content') }}</textarea>

                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Gambar Pengumuman (Opsional)
                        </label>

                        <input type="file"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/*">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan Pengumuman
                        </button>

                        <a href="{{ route('admin.announcements.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </main>
    </x-admin-layout>

</body>
</html>

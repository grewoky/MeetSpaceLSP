
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ruangan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                MeetSpace Admin
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">Tambah Ruangan</h2>
            <p class="text-secondary">
                Masukkan informasi ruang meeting yang ingin ditambahkan.
            </p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Ruangan</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Meeting Room A" required>
                        @error('name')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Deskripsi fasilitas dan ruangan" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kapasitas (orang)</label>
                        <input type="number" name="capacity" class="form-control"
                               value="{{ old('capacity') }}"
                               min="1" placeholder="Contoh: 10" required>
                        @error('capacity')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location') }}"
                               placeholder="Contoh: Lantai 2" required>
                        @error('location')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Ruangan</label>
                        <input type="file" name="image" class="form-control"
                               accept="image/jpeg,image/png,image/webp">
                        <small class="text-secondary">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        @error('image')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status Ruangan</label>
                        <select name="status" class="form-select" required>
                            <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>
                                Maintenance
                            </option>
                        </select>
                        @error('status')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            Simpan Ruangan
                        </button>

                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary px-4">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</body>
</html>

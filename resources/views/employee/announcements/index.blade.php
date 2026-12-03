<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h3 class="ms-page-title">Pengumuman</h3>
                <p class="ms-page-description">Informasi terbaru dari Admin MeetSpace.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('employee.announcements.index') }}" class="row g-2 align-items-end mb-4">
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
                    <a href="{{ route('employee.announcements.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @forelse ($announcements as $announcement)

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    @if ($announcement->image)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $announcement->image) }}"
                                alt="Gambar Pengumuman"
                                class="img-fluid rounded-3 ms-announcement-image"
                            >
                        </div>
                    @endif

                    <h5 class="fw-bold">
                        {{ $announcement->title }}
                    </h5>

                    <p class="text-secondary mb-3 ms-announcement-content">
                        {{ $announcement->content }}
                    </p>

                    <small class="text-muted">
                        Dipublikasikan pada
                        {{ $announcement->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                    </small>

                </div>
            </div>

        @empty

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body ms-empty-state">
                    <h5>{{ request()->hasAny(['search', 'date_from', 'date_to']) ? 'Tidak Ada Hasil Pencarian' : 'Belum Ada Pengumuman' }}</h5>
                    <p class="mb-0">
                        {{ request()->hasAny(['search', 'date_from', 'date_to']) ? 'Coba sesuaikan kata kunci atau rentang tanggal.' : 'Saat ini belum ada informasi atau pengumuman terbaru.' }}
                    </p>
                </div>
            </div>

        @endforelse

        <x-list-pagination :items="$announcements" label="pengumuman" />
    </main>
    </x-employee-layout>
</body>
</html>
